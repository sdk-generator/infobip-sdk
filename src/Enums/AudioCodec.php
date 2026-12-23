<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum AudioCodec: string
{
    case G729 = 'G729';
    case PCMA = 'PCMA';
    case PCMU = 'PCMU';
}
