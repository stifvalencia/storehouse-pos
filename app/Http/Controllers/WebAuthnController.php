<?php

namespace App\Http\Controllers;

use App\Models\WebAuthnCredential;
use Cose\Algorithm\Signature\ECDSA\ES256;
use Cose\Algorithm\Signature\RSA\RS256;
use Cose\Algorithm\Manager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use ParagonIE\ConstantTime\Base64UrlSafe;
use Symfony\Component\Serializer\SerializerInterface;
use Webauthn\AttestationStatement\AttestationStatementSupportManager;
use Webauthn\AttestationStatement\NoneAttestationStatementSupport;
use Webauthn\AuthenticatorAssertionResponse;
use Webauthn\AuthenticatorAssertionResponseValidator;
use Webauthn\AuthenticatorAttestationResponse;
use Webauthn\AuthenticatorAttestationResponseValidator;
use Webauthn\AuthenticationExtensions\AuthenticationExtensions;
use Webauthn\AuthenticatorSelectionCriteria;
use Webauthn\CeremonyStep\CeremonyStepManagerFactory;
use Webauthn\CredentialRecord;
use Webauthn\Denormalizer\WebauthnSerializerFactory;
use Webauthn\PublicKeyCredential;
use Webauthn\PublicKeyCredentialCreationOptions;
use Webauthn\PublicKeyCredentialParameters;
use Webauthn\PublicKeyCredentialRequestOptions;
use Webauthn\PublicKeyCredentialRpEntity;
use Webauthn\PublicKeyCredentialUserEntity;

class WebAuthnController extends Controller
{
    private SerializerInterface $serializer;

    private AuthenticatorAttestationResponseValidator $attestationValidator;

    private AuthenticatorAssertionResponseValidator $assertionValidator;

    private CeremonyStepManagerFactory $ceremonyFactory;

    public function __construct()
    {
        $attestationSupportManager = new AttestationStatementSupportManager([
            new NoneAttestationStatementSupport(),
        ]);

        $this->serializer = (new WebauthnSerializerFactory($attestationSupportManager))->create();

        $algorithmManager = Manager::create()->add(ES256::create(), RS256::create());

        $this->ceremonyFactory = new CeremonyStepManagerFactory();
        $this->ceremonyFactory->setAlgorithmManager($algorithmManager);
        $this->ceremonyFactory->setAllowedOrigins(['http://localhost:8000']);

        $this->attestationValidator = new AuthenticatorAttestationResponseValidator(
            $this->ceremonyFactory->creationCeremony()
        );

        $this->assertionValidator = new AuthenticatorAssertionResponseValidator(
            $this->ceremonyFactory->requestCeremony()
        );
    }

    private function getRpId(): string
    {
        return 'localhost';
    }

    public function status(): \Illuminate\Http\JsonResponse
    {
        $user = Auth::user();
        $hasCredentials = WebAuthnCredential::where('user_id', $user->id)->exists();

        $ua = request()->header('User-Agent', '');
        $browserSupported = function_exists('sodium_crypto_sign_verify_detached');

        return response()->json([
            'has_credentials' => $hasCredentials,
            'available' => $browserSupported,
            'browser_supported' => $browserSupported,
            'rp_id' => $this->getRpId(),
            'host' => request()->getHost(),
        ]);
    }

    public function attestationOptions(): \Illuminate\Http\JsonResponse
    {
        $user = Auth::user();
        $host = $this->getRpId();

        $rpEntity = new PublicKeyCredentialRpEntity(
            name: config('app.name', 'Tienda Laravel'),
            id: $host,
        );

        $userEntity = new PublicKeyCredentialUserEntity(
            name: $user->email,
            id: (string) $user->id,
            displayName: $user->name ?? $user->email,
        );

        $challenge = random_bytes(32);

        $existingCreds = WebAuthnCredential::where('user_id', $user->id)->get();
        $excludeCredentials = [];
        foreach ($existingCreds as $cred) {
            $record = $this->serializer->deserialize(
                $cred->public_key_credential_source,
                CredentialRecord::class,
                'json',
            );
            $excludeCredentials[] = $record->getPublicKeyCredentialDescriptor();
        }

        $creationOptions = new PublicKeyCredentialCreationOptions(
            rp: $rpEntity,
            user: $userEntity,
            challenge: $challenge,
            pubKeyCredParams: [
                new PublicKeyCredentialParameters('public-key', -7),
                new PublicKeyCredentialParameters('public-key', -257),
            ],
            authenticatorSelection: new AuthenticatorSelectionCriteria(
                authenticatorAttachment: 'platform',
                userVerification: 'preferred',
                residentKey: 'preferred',
            ),
            attestation: 'none',
            excludeCredentials: $excludeCredentials,
            timeout: 60000,
        );

        session()->put('webauthn_creation_challenge', $challenge);

        $json = $this->serializer->serialize($creationOptions, 'json');

        return response()->json(json_decode($json, true));
    }

    public function attestationResult(Request $httpRequest): \Illuminate\Http\JsonResponse
    {
        $challenge = session()->pull('webauthn_creation_challenge');
        if ($challenge === null) {
            return response()->json(['success' => false, 'message' => 'No registration challenge found. Please try again.'], 400);
        }

        try {
            $data = $httpRequest->json()->all();

            $publicKeyCredential = $this->serializer->deserialize(
                json_encode($data),
                PublicKeyCredential::class,
                'json',
            );

            $response = $publicKeyCredential->response;
            if (!($response instanceof AuthenticatorAttestationResponse)) {
                throw new \RuntimeException('Invalid response type');
            }

            $host = $this->getRpId();

            $creationOptions = new PublicKeyCredentialCreationOptions(
                rp: new PublicKeyCredentialRpEntity(config('app.name', 'Tienda Laravel'), $host),
                user: new PublicKeyCredentialUserEntity(
                    Auth::user()->email,
                    (string) Auth::id(),
                    Auth::user()->name ?? Auth::user()->email,
                ),
                challenge: $challenge,
                pubKeyCredParams: [
                    new PublicKeyCredentialParameters('public-key', -7),
                    new PublicKeyCredentialParameters('public-key', -257),
                ],
                authenticatorSelection: new AuthenticatorSelectionCriteria(
                    authenticatorAttachment: 'platform',
                    userVerification: 'preferred',
                    residentKey: 'preferred',
                ),
                attestation: 'none',
                timeout: 60000,
            );

            $credentialRecord = $this->attestationValidator->check(
                $response,
                $creationOptions,
                $host,
            );

            $credentialJson = $this->serializer->serialize($credentialRecord, 'json');

            WebAuthnCredential::create([
                'user_id' => Auth::id(),
                'credential_id' => Base64UrlSafe::encodeUnpadded($credentialRecord->publicKeyCredentialId),
                'public_key_credential_source' => $credentialJson,
                'type' => $credentialRecord->type,
                'transports' => $credentialRecord->transports,
            ]);

            return response()->json(['success' => true, 'message' => 'Huella registrada correctamente con Windows Hello.']);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar: ' . $e->getMessage(),
            ], 400);
        }
    }

    public function assertionOptions(): \Illuminate\Http\JsonResponse
    {
        $user = Auth::user();
        $host = $this->getRpId();

        $credentials = WebAuthnCredential::where('user_id', $user->id)->get();

        $challenge = random_bytes(32);

        $allowCredentials = [];
        foreach ($credentials as $cred) {
            $record = $this->serializer->deserialize(
                $cred->public_key_credential_source,
                CredentialRecord::class,
                'json',
            );
            $allowCredentials[] = $record->getPublicKeyCredentialDescriptor();
        }

        $requestOptions = new PublicKeyCredentialRequestOptions(
            challenge: $challenge,
            rpId: $host,
            allowCredentials: $allowCredentials,
            userVerification: 'preferred',
            timeout: 60000,
        );

        session()->put('webauthn_assertion_challenge', $challenge);

        $json = $this->serializer->serialize($requestOptions, 'json');

        return response()->json(json_decode($json, true));
    }

    public function assertionResult(Request $httpRequest): \Illuminate\Http\JsonResponse
    {
        $challenge = session()->pull('webauthn_assertion_challenge');
        if ($challenge === null) {
            return response()->json(['success' => false, 'message' => 'No authentication challenge found. Please try again.'], 400);
        }

        try {
            $data = $httpRequest->json()->all();

            $publicKeyCredential = $this->serializer->deserialize(
                json_encode($data),
                PublicKeyCredential::class,
                'json',
            );

            $response = $publicKeyCredential->response;
            if (!($response instanceof AuthenticatorAssertionResponse)) {
                throw new \RuntimeException('Invalid response type');
            }

            $host = $this->getRpId();
            $credentialId = Base64UrlSafe::encodeUnpadded($publicKeyCredential->rawId);

            $stored = WebAuthnCredential::where('user_id', Auth::id())
                ->where('credential_id', $credentialId)
                ->first();

            if (!$stored) {
                $allCreds = WebAuthnCredential::where('user_id', Auth::id())->get();
                foreach ($allCreds as $c) {
                    $decoded = Base64UrlSafe::decodeNoPadding($c->credential_id);
                    if ($decoded === $publicKeyCredential->rawId) {
                        $stored = $c;
                        break;
                    }
                }
                if (!$stored) {
                    throw new \RuntimeException('Credential not found. Register your fingerprint first.');
                }
            }

            $credentialRecord = $this->serializer->deserialize(
                $stored->public_key_credential_source,
                CredentialRecord::class,
                'json',
            );

            $requestOptions = new PublicKeyCredentialRequestOptions(
                challenge: $challenge,
                rpId: $host,
                allowCredentials: [$credentialRecord->getPublicKeyCredentialDescriptor()],
                userVerification: 'preferred',
                timeout: 60000,
            );

            $this->assertionValidator->check(
                $credentialRecord,
                $response,
                $requestOptions,
                $host,
                null,
            );

            $updatedJson = $this->serializer->serialize($credentialRecord, 'json');
            $stored->update([
                'public_key_credential_source' => $updatedJson,
            ]);

            return response()->json(['success' => true, 'message' => 'Huella verificada correctamente con Windows Hello.']);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al verificar: ' . $e->getMessage(),
            ], 400);
        }
    }

    public function deleteCredentials(): \Illuminate\Http\JsonResponse
    {
        WebAuthnCredential::where('user_id', Auth::id())->delete();

        return response()->json(['success' => true, 'message' => 'Credenciales eliminadas.']);
    }
}
