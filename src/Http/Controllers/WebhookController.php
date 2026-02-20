<?php

namespace NadrDev\Digiflazz\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use NadrDev\Digiflazz\Http\WebhookHandler;
use NadrDev\Digiflazz\Exceptions\ApiException;

class WebhookController
{
    public function handle(Request $request, WebhookHandler $webhookHandler): JsonResponse
    {
        try {
            $signature = $request->header('X-Digiflazz-Signature') 
                ?? $request->header('X-Signature')
                ?? $request->input('signature');

            if (!$signature) {
                return response()->json([
                    'success' => false,
                    'message' => 'Missing signature',
                ], 400);
            }

            $content = $request->getContent();
            $payload = json_decode($content, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid JSON payload',
                ], 400);
            }

            $data = $webhookHandler->handle($payload, $signature);

            $this->processTransaction($data);

            return response()->json([
                'success' => true,
                'message' => 'Webhook received successfully',
            ]);
        } catch (ApiException $e) {
            Log::error('DigiFlazz webhook verification failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Invalid signature',
            ], 401);
        } catch (\Exception $e) {
            Log::error('DigiFlazz webhook error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Internal server error',
            ], 500);
        }
    }

    protected function processTransaction(array $data): void
    {
        Log::info('DigiFlazz webhook received', $data);

        event(new \NadrDev\Digiflazz\Events\TransactionStatusChanged($data));
    }
}
