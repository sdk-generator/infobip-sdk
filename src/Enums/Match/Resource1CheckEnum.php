<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Match;

/**
 * Match result.
 *
 * Used by:
 * - Mi.NationalIdentityNumber.Resource1.Check.Post.Match
 */
enum Resource1CheckEnum: string
{
    case MATCHED = 'MATCHED';
    case NOTMATCHED = 'NOT_MATCHED';
}
