<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Channel used for sending for which blocklist happened.
 *
 * Used by:
 * - 2c1d05f3dc2f46851efe83e0fa7d26e3f8a2e8ee522f9adaaba58b0a33a2be33.CreatableChannel
 */
enum CreatableChannelEnum: string
{
    case EMAIL = 'EMAIL';
    case MMS = 'MMS';
    case RCS = 'RCS';
    case SMS = 'SMS';
    case VIBER = 'VIBER';
    case WHATSAPP = 'WHATSAPP';
}
