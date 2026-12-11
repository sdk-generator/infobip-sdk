<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Outcome of the appeal. Present only when the appeal status is COMPLETED.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.BrandAppealOutcome
 * - 99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2.QueryAggregateDataStatus
 */
enum BrandAppealOutcomeEnum: string
{
    case FAILED = 'FAILED';
    case SUCCESS = 'SUCCESS';
}
