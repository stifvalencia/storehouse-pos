<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::create('/profile', 'GET')
);
// We need to be authenticated.
$user = App\Models\User::first();
auth()->login($user);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::create('/profile', 'GET')
);
echo $response->getContent();
