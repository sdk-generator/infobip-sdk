<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Match;

/**
 * Information if user with provided national identity number owns provided MSISDN.
 *
 * Used by:
 * - c33580c9fc909cbe636f10f5fddd71adf658d961011f6b0e7df8bbb45e9ab4cb.QueryResultResponse.NiAttributes.NationalIdentityNumber.Match
 */
enum IdentityNumberEnum: string
{
    case MATCHED = 'MATCHED';
    case NOTMATCHED = 'NOT_MATCHED';
    case NODATA = 'NO_DATA';
}
