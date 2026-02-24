<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\SsoToken;
use App\Models\User;

Route::get('/verify-sso-token/{token}', function ($token) {

    $record = SsoToken::where('token', $token)->first();

    if (!$record) {
        return response()->json(['error' => 'Invalid token'], 401);
    }

    $user = User::find($record->user_id);

    return response()->json($user);
});