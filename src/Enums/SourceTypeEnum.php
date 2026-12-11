<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Represents the way blocklist record was created:
 *
 * CUSTOM - blocklist record that was created manually
 *
 * MO - blocklist record automatically created once an end user unsubscribes by replying with a specific keyword (e.g.: STOP). This is applicable for the following channels: SMS, MMS.
 *
 * URL_OPT_OUT - blocklist record automatically created once an end user clicks an opt-out link included in the message.
 *
 * CAMPAIGN - blocklist record automatically created through a triggered event in the Flow (e.g., if the message was not opened in 24h, add to blocklist).
 *
 * If source type is omitted while deleting, all blocklists that match delete request will be deleted regardless of the source type.
 *
 * Used by:
 * - 2c1d05f3dc2f46851efe83e0fa7d26e3f8a2e8ee522f9adaaba58b0a33a2be33.SourceType
 */
enum SourceTypeEnum: string
{
    case CAMPAIGN = 'CAMPAIGN';
    case CUSTOM = 'CUSTOM';
    case MO = 'MO';
    case URLOPTOUT = 'URL_OPT_OUT';
}
