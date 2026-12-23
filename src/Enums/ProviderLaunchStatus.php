<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ProviderLaunchStatus: string
{
    case COMPLETED = 'COMPLETED';
    case INPROGRESS = 'IN_PROGRESS';
    case NEWModel = 'NEW';
    case NOTREQUESTED = 'NOT_REQUESTED';
    case PENDING = 'PENDING';
    case REJECTED = 'REJECTED';
}
