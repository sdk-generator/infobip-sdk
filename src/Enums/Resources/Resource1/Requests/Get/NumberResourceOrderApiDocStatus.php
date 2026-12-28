<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Resources\Resource1\Requests\Get;

enum NumberResourceOrderApiDocStatus: string
{
    case AUTOMATICVALIDATION = 'AUTOMATIC_VALIDATION';
    case CANCELED = 'CANCELED';
    case COMPLETED = 'COMPLETED';
    case INPROGRESS = 'IN_PROGRESS';
    case INREVIEW = 'IN_REVIEW';
    case PENDING = 'PENDING';
    case PENDINGREVIEW = 'PENDING_REVIEW';
    case REJECTED = 'REJECTED';
    case UPDATEREQUESTED = 'UPDATE_REQUESTED';
    case UPDATEREQUESTEDBYINTERNALREVIEWER = 'UPDATE_REQUESTED_BY_INTERNAL_REVIEWER';
}
