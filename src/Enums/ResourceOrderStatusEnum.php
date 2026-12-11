<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Live resource request status at query time.
 *
 * Used by:
 * - c8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf.ResourceOrderStatus
 */
enum ResourceOrderStatusEnum: string
{
    case AUTOMATICVALIDATION = 'AUTOMATIC_VALIDATION';
    case CANCELED = 'CANCELED';
    case COMPLETED = 'COMPLETED';
    case EXPIRED = 'EXPIRED';
    case INPROGRESS = 'IN_PROGRESS';
    case INREVIEW = 'IN_REVIEW';
    case PENDING = 'PENDING';
    case PENDINGREVIEW = 'PENDING_REVIEW';
    case REJECTED = 'REJECTED';
    case UPDATEREQUESTED = 'UPDATE_REQUESTED';
    case UPDATEREQUESTEDBYINTERNALREVIEWER = 'UPDATE_REQUESTED_BY_INTERNAL_REVIEWER';
}
