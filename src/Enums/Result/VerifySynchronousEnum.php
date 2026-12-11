<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Result;

/**
 * Verification result.
 *
 * Used by:
 * - Mi.Verification.Resource1.Verify.Synchronous.Post.Result
 * - Mi.Verification.Resource1.Verify.ZeroRated.Post.Result
 */
enum VerifySynchronousEnum: string
{
    case INVALID = 'INVALID';
    case VALID = 'VALID';
}
