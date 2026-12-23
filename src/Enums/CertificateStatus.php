<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CertificateStatus: string
{
    case EXPIRED = 'EXPIRED';
    case PROCESSING = 'PROCESSING';
    case READY = 'READY';
}
