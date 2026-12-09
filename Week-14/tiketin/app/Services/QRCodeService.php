<?php

namespace App\Services;

use chillerlan\QRCode\QRCode;

class QRCodeService
{
    /** SVG data URI for <img src>, usable in browser and Dompdf. */
    public function dataUri(string $data): string
    {
        return (new QRCode())->render($data);
    }
}
