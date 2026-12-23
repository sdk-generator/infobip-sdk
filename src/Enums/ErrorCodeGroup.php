<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ErrorCodeGroup: string
{
    case HANDSETERRORS = 'HANDSET_ERRORS';
    case OK = 'OK';
    case OPERATORERRORS = 'OPERATOR_ERRORS';
    case USERERRORS = 'USER_ERRORS';
}
