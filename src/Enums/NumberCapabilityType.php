<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum NumberCapabilityType: string
{
    case MMS = 'MMS';
    case SMS = 'SMS';
    case VOICE = 'VOICE';
    case WHATSAPP = 'WHATSAPP';
    case WHATSAPPVOICE = 'WHATSAPP_VOICE';
}
