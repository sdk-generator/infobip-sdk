<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Vocalize\Resource2\Scores\Put;

enum Channel: string
{
    case RCS = 'RCS';
    case UNKNOWN = 'UNKNOWN';
    case WEB = 'WEB';
    case WHATSAPP = 'WHATSAPP';
}
