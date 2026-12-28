<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ResourceNumberCapability: string
{
    case MMS = 'MMS';
    case SMS = 'SMS';
    case VOICE = 'VOICE';
}
