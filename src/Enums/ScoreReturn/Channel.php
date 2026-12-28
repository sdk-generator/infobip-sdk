<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\ScoreReturn;

enum Channel: string
{
    case RCS = 'RCS';
    case UNKNOWN = 'UNKNOWN';
    case WEB = 'WEB';
    case WHATSAPP = 'WHATSAPP';
}
