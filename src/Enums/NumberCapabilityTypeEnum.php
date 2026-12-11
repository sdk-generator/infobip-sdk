<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * An array of communication channels the number can support.
 *
 * Used by:
 * - 7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.NumberCapabilityType
 */
enum NumberCapabilityTypeEnum: string
{
    case MMS = 'MMS';
    case SMS = 'SMS';
    case VOICE = 'VOICE';
    case WHATSAPP = 'WHATSAPP';
    case WHATSAPPVOICE = 'WHATSAPP_VOICE';
}
