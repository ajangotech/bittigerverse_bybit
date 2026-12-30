<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OrdersController extends Controller
{
    public function orders()
    {
        return view('orders.orders');
    }

    public function markPaid(Request $request, string $orderId)
    {
        $user = $request->user();
        $baseUrl = rtrim((string) $user->api_url, '/');

        if (!$baseUrl || !$user->bybit_api_key || !$user->bybit_api_secret) {
            return response()->json([
                'status' => false,
                'error' => 'Bybit API credentials or API URL are missing.',
            ], 422);
        }

        $paymentType = trim((string) $request->input('paymentType', ''));
        $paymentId = trim((string) $request->input('paymentId', ''));

        if ($paymentType === '' || $paymentId === '' || $paymentId === '-1') {
            $detailsResponse = Http::timeout(30)->acceptJson()->post($baseUrl.'/order-details', [
                'api_key' => $user->bybit_api_key,
                'api_secret' => $user->bybit_api_secret,
                'orderId' => $orderId,
            ]);

            if ($detailsResponse->ok()) {
                $details = $detailsResponse->json();
                [$paymentType, $paymentId] = $this->extractPaymentTerm($details, $orderId);
            }
        }

        if ($paymentType === '' || $paymentId === '' || $paymentId === '-1') {
            $paymentResponse = Http::timeout(30)->acceptJson()->post($baseUrl.'/payment-types', [
                'api_key' => $user->bybit_api_key,
                'api_secret' => $user->bybit_api_secret,
            ]);

            if ($paymentResponse->ok()) {
                $paymentMethods = $paymentResponse->json('result') ?? [];
                foreach ($paymentMethods as $method) {
                    $id = (string) ($method['id'] ?? '');
                    $name = (string) (
                        $method['paymentConfigVo']['paymentName']
                        ?? $method['paymentType']
                        ?? $method['paymentMethod']
                        ?? ''
                    );
                    $online = (string) ($method['online'] ?? '1');

                    if ($id !== '' && $id !== '-1' && $online === '1' && strcasecmp($name, 'Balance') !== 0) {
                        $paymentType = $name;
                        $paymentId = $id;
                        break;
                    }
                }
            }
        }

        if ($paymentType === '' || $paymentId === '' || $paymentId === '-1') {
            return response()->json([
                'status' => false,
                'error' => 'No valid P2P payment term found for this order.',
            ], 422);
        }

        $markResponse = Http::timeout(30)->acceptJson()->post($baseUrl.'/mark-as-paid', [
            'api_key' => $user->bybit_api_key,
            'api_secret' => $user->bybit_api_secret,
            'orderId' => $orderId,
            'paymentType' => $paymentType,
            'paymentId' => $paymentId,
        ]);

        $body = $markResponse->json() ?? [];
        $successful = $markResponse->ok()
            && (
                !empty($body['result'])
                || (int) ($body['ret_code'] ?? -1) === 0
                || (int) ($body['retCode'] ?? -1) === 0
                || ($body['status'] ?? null) === true
            );

        return response()->json([
            'status' => $successful,
            'retCode' => $body['retCode'] ?? $body['ret_code'] ?? null,
            'ret_msg' => $body['ret_msg'] ?? $body['retMsg'] ?? $body['error'] ?? null,
            'paymentType' => $paymentType,
            'paymentId' => $paymentId,
            'result' => $body,
        ], $successful ? 200 : 422);
    }

    private function extractPaymentTerm(array $payload, string $orderId): array
    {
        $candidates = [
            $payload['result']['paymentTermList'] ?? null,
            $payload['result']['paymentInfo'] ?? null,
            $payload['paymentTermList'] ?? null,
            $payload['paymentInfo'] ?? null,
        ];

        foreach ($candidates as $terms) {
            if (!is_array($terms) || empty($terms)) {
                continue;
            }
            $term = is_array($terms[0] ?? null) ? $terms[0] : $terms;
            $type = (string) (
                $term['paymentType'] ?? $term['paymentMethod'] ?? $term['type'] ?? ''
            );
            $id = (string) (
                $term['paymentId'] ?? $term['id'] ?? ''
            );
            if ($type !== '' && $id !== '' && $id !== '-1') {
                return [$type, $id];
            }
        }

        return ['', ''];
    }
}
