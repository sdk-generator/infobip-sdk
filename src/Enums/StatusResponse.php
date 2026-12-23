<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum StatusResponse: string
{
    case FAILURE = 'FAILURE';
    case INPROGRESS = 'IN_PROGRESS';
    case SUCCESS = 'SUCCESS';
}
