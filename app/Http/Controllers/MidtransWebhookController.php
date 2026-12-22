<?php

namespace App\Http\Controllers;

use App\Services\Payment\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class MidtransWebhookController extends Controller
{
    public function notification(Request $request, MidtransService $midtrans): JsonResponse
    {
        $payload = $request->all();

        if (!is_array($payload) || empty($payload['order_id'])) {
            return response()->json(['message' => 'Payload tidak valid.'], 400);
        }

        if (!$midtrans->verifySignature($payload)) {
            return response()->json(['message' => 'Signature tidak valid.'], 403);
        }

        try {
            $pembayaran = $midtrans->applyGatewayStatus($payload, true);

            return response()->json([
                'status' => 'ok',
                'kode_transaksi' => $pembayaran->kode_transaksi,
                'payment_status' => $pembayaran->status,
            ]);
        } catch (Throwable $exception) {
            report($exception);

            $statusCode = str_contains($exception->getMessage(), 'tidak ditemukan') ? 404 : 422;

            return response()->json([
                'message' => 'Notifikasi tidak dapat diproses.',
            ], $statusCode);
        }
    }
}
