<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum Status12: string
{
    case COMPLETED = 'COMPLETED';
    case REJECTED = 'REJECTED';
    case UPDATEREQUESTED = 'UPDATE_REQUESTED';
    case UPDATEREQUESTEDBYINTERNALREVIEWER = 'UPDATE_REQUESTED_BY_INTERNAL_REVIEWER';
}
