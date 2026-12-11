<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The current status of the AI campaign review.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.ExternalAutomaticReviewStatus
 */
enum ExternalAutomaticReviewStatusEnum: string
{
    case COMPLIANT = 'COMPLIANT';
    case NONCOMPLIANT = 'NON_COMPLIANT';
    case PROCESSING = 'PROCESSING';
}
