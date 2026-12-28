<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum FaxType: string
{
    case INBAND = 'INBAND';
    case NONE = 'NONE';
    case T38 = 'T38';
}
