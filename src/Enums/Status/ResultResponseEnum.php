<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Status;

/**
 * Advanced silent mobile verification request status.
 *
 * Used by:
 * - aaab91bc67ad6fdd15298ef61b480f76a93a7cae8c7684c83b1e909cda7f154f.ResultResponse.Status
 */
enum ResultResponseEnum: string
{
    case COMPLETED = 'COMPLETED';
    case DEVICEREDIRECT = 'DEVICE_REDIRECT';
}
