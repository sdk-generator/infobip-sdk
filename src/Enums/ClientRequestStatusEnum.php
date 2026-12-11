<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Request processing status.
 *
 * Used by:
 * - 99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2.ClientRequestStatus
 */
enum ClientRequestStatusEnum: string
{
    case FAILED = 'FAILED';
    case INPROGRESS = 'IN_PROGRESS';
    case SUCCESS = 'SUCCESS';
}
