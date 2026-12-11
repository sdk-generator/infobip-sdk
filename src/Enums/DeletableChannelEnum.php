<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Channel for which blocklist record/s will be removed.
 *
 * Used by:
 * - 2c1d05f3dc2f46851efe83e0fa7d26e3f8a2e8ee522f9adaaba58b0a33a2be33.DeletableChannel
 */
enum DeletableChannelEnum: string
{
    case APPLEMB = 'APPLE_MB';
    case EMAIL = 'EMAIL';
    case MMS = 'MMS';
    case RCS = 'RCS';
    case SMS = 'SMS';
    case VIBER = 'VIBER';
    case WHATSAPP = 'WHATSAPP';
}
