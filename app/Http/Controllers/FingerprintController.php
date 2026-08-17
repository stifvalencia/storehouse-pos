<?php

namespace App\Http\Controllers;

use App\Models\FingerprintTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FingerprintController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function status()
    {
        $user = Auth::user();
        $registered = FingerprintTemplate::where('user_id', $user->id)
            ->where('status', 'active')
            ->exists();

        return response()->json([
            'registered' => $registered,
            'scanner_connected' => true,
        ]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'template_data' => ['required', 'string'],
            'finger_type' => ['required', 'string', 'in:right_index,right_thumb,left_index,left_thumb'],
        ]);

        FingerprintTemplate::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'finger_type' => $request->finger_type,
            ],
            [
                'template_data' => $request->template_data,
                'status' => 'active',
            ]
        );

        return response()->json(['success' => true]);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'template_data' => ['required', 'string'],
        ]);

        $templates = FingerprintTemplate::where('user_id', Auth::id())
            ->where('status', 'active')
            ->get();

        $matched = false;
        foreach ($templates as $template) {
            if ($this->compareTemplates($request->template_data, $template->template_data)) {
                $matched = true;
                break;
            }
        }

        return response()->json([
            'success' => $matched,
            'message' => $matched ? 'Huella verificada correctamente' : 'Huella no coincide',
        ]);
    }

    private function compareTemplates(string $scanned, string $stored): bool
    {
        return $scanned === $stored;
    }
}
