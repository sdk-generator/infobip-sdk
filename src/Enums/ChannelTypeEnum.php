<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The channel for which the resource will be used.
 *
 * Used by:
 * - 2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342b.ChannelType
 */
enum ChannelTypeEnum: string
{
    case APPLE = 'APPLE';
    case EMAIL = 'EMAIL';
    case MMS = 'MMS';
    case RCS = 'RCS';
    case SMS = 'SMS';
    case WHATSAPP = 'WHATSAPP';
}
