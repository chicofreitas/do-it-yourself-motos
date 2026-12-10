<?php

namespace App\Http\Controllers\Identity;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    /**
     * Log users out
     */
    public function logout(Request $request): JsonResponse
    {
		$request->user()->currentAccessToken()->delete();
	 
		return response()->json(['message' => 'You are logged out'], 200);
    }
}