<?php

use Illuminate\Support\Facades\Route;
use Tasklink\Http\Controllers\OAuthCallbackController;

// GET {prefix}/callback completes the OAuth handshake. Loaded by the service
// provider only when tasklink.callback.enabled is true.
Route::get('/callback', OAuthCallbackController::class)->name('tasklink.callback');
