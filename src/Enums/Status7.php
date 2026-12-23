<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum Status7: string
{
    case UPDATEREQUESTED = 'UPDATE_REQUESTED';
    case UPDATEREQUESTEDBYINTERNALREVIEWER = 'UPDATE_REQUESTED_BY_INTERNAL_REVIEWER';
}
