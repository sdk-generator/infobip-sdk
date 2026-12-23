<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ClientRequestStatus: string
{
    case FAILED = 'FAILED';
    case INPROGRESS = 'IN_PROGRESS';
    case SUCCESS = 'SUCCESS';
}
