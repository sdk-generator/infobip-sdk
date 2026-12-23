<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913ProviderLaunchStatus: string
{
    case COMPLETED = 'COMPLETED';
    case INPROGRESS = 'IN_PROGRESS';
    case NEWModel = 'NEW';
    case NOTREQUESTED = 'NOT_REQUESTED';
    case PENDING = 'PENDING';
    case REJECTED = 'REJECTED';
}
