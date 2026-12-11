<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Code;

/**
 * Error code.
 *
 * Used by:
 * - Errors.Camara.KycMatch.V03.MatchResource.PostStatus404.Code
 * - Errors.Camara.NumberRecycling.V02.Check.PostStatus404.Code
 */
enum ResourcePostStatus404Enum: string
{
    case IDENTIFIERNOTFOUND = 'IDENTIFIER_NOT_FOUND';
}
