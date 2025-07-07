<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class FCMTokenCheckController extends Controller
{
    use ApiResponse;
    /**
     * Check if the user's FCM token is valid.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkToken()
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        $fcmToken = $user->firebaseTokens;
        if ($fcmToken) {
            return $this->success($fcmToken, 'Token is here', 200);
        } else {
            return $this->error([], 'Token Not Found', 404);
        }
    }
}
