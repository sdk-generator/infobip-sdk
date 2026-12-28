<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RcsOutboundEventContentType: string
{
    case SEEN = 'SEEN';
    case TYPINGINDICATOR = 'TYPING_INDICATOR';
}
