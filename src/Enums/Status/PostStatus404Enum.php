<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Status;

/**
 * HTTP status code.
 *
 * Used by:
 * - Errors.Camara.KycMatch.V03.MatchResource.PostStatus404.Status
 * - Errors.Status404.Status
 * - Errors.Camara.NumberRecycling.V02.Check.PostStatus404.Status
 * - Errors.Camara.SimSwap.V0.Check.PostStatus404.Status
 */
enum PostStatus404Enum: int
{
    case Value404 = 404;
}
