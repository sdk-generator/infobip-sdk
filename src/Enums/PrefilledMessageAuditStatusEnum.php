<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The audit status of the prefilled message. Supported values are: REJECT and PASS.
 *
 * Used by:
 * - e2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7c.PrefilledMessageAuditStatusEnum
 * - e2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7c.TikTokReferralSourceStatus
 */
enum PrefilledMessageAuditStatusEnum: string
{
    case PASS = 'PASS';
    case REJECT = 'REJECT';
    case UNKNOWN = 'UNKNOWN';
}
