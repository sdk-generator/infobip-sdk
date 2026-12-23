<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ConnectionTestResult: string
{
    case FAIL = 'FAIL';
    case SUCCESS = 'SUCCESS';
}
