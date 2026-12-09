<?php

namespace App\Controllers;

use App\Services\PaymentService;

class WebhookController extends BaseController
{
    /** POST /webhooks/payment with header X-Signature: hex HMAC-SHA256(body, webhookSecret). */
    public function payment()
    {
        [$code, $message] = (new PaymentService())->handleWebhook(
            (string) $this->request->getBody(),
            $this->request->getHeaderLine('X-Signature') ?: null
        );

        return $this->response->setStatusCode($code)->setJSON(['message' => $message]);
    }
}
