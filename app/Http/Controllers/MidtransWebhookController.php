<?php

namespace App\Http\Controllers;

use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function __invoke(Request $request, MidtransService $midtrans): JsonResponse
    {
        try {
            $result = $midtrans->handleNotification($request->all());
        } catch (\Throwable $e) {
            Log::warning('Midtrans webhook gagal diproses.', ['error' => $e->getMessage()]);

            return response()->json(['message' => 'Webhook error'], 400);
        }

        if (($result['status'] ?? '') === 'not_found') {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        return response()->json(['message' => 'ok']);
    }
}
