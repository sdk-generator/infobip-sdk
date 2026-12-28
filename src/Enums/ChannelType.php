<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ChannelType: string
{
    case APPLE = 'APPLE';
    case EMAIL = 'EMAIL';
    case MMS = 'MMS';
    case RCS = 'RCS';
    case SMS = 'SMS';
    case WHATSAPP = 'WHATSAPP';
}
