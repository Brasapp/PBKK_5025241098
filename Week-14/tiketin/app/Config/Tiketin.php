<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * App settings. Override any of them in .env, e.g. `tiketin.adminFee = 5000`.
 */
class Tiketin extends BaseConfig
{
    /** Flat fee added to every booking (Rp). */
    public int $adminFee = 5000;

    /** Minutes a pending booking holds its stock before it expires (PRD 17: 15 minutes). */
    public int $paymentTimeout = 15;

    /** HMAC-SHA256 secret shared with the payment gateway for webhook signatures. */
    public string $webhookSecret = 'change-me-in-env';

    /** Payment methods offered at checkout. */
    public array $paymentMethods = [
        'virtual_account' => 'Virtual Account',
        'qris'            => 'QRIS',
        'ewallet'         => 'E-Wallet',
        'bank_transfer'   => 'Transfer Bank',
    ];
}
