<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Status;

/**
 * Silent Mobile Verification request status.
 *
 * Used by:
 * - Mi.Verification.Resource1.Verify.Post.Status
 */
enum Resource1VerifyEnum: string
{
    case REDIRECT = 'REDIRECT';
}
