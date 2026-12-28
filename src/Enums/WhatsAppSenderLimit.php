<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum WhatsAppSenderLimit: string
{
    case LIMIT100K = 'LIMIT_100K';
    case LIMIT10K = 'LIMIT_10K';
    case LIMIT250 = 'LIMIT_250';
    case LIMIT2K = 'LIMIT_2K';
    case LIMITNA = 'LIMIT_NA';
    case UNLIMITED = 'UNLIMITED';
}
