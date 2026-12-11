<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Status;

/**
 * Silent Mobile Verification request status.
 *
 * Used by:
 * - Errors.Status400Variant3.Status
 * - Errors.Status422Variant3.Status
 * - Errors.Status500Variant4.Status
 * - Errors.Status400Variant4.Result
 * - Errors.Status422Variant4.Result
 * - Errors.Status500Variant5.Result
 */
enum Status400Variant3Enum: string
{
    case ERROR = 'ERROR';
}
