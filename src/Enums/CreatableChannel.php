<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CreatableChannel: string
{
    case EMAIL = 'EMAIL';
    case MMS = 'MMS';
    case RCS = 'RCS';
    case SMS = 'SMS';
    case VIBER = 'VIBER';
    case WHATSAPP = 'WHATSAPP';
}
