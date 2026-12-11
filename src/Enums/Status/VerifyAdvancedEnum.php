<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Status;

/**
 * Silent Mobile Verification request status.
 *
 * Used by:
 * - Mi.Verification.Resource1.Verify.Advanced.Post.Status
 */
enum VerifyAdvancedEnum: string
{
    case ACCEPTED = 'ACCEPTED';
}
