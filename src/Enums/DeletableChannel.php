<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum DeletableChannel: string
{
    case APPLEMB = 'APPLE_MB';
    case EMAIL = 'EMAIL';
    case MMS = 'MMS';
    case RCS = 'RCS';
    case SMS = 'SMS';
    case VIBER = 'VIBER';
    case WHATSAPP = 'WHATSAPP';
}
