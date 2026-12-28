<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessageType: string
{
    case MMS = 'MMS';
    case SMS = 'SMS';
}
