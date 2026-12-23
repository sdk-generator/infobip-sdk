<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum InboundPhoneType: string
{
    case CELL = 'CELL';
    case HOME = 'HOME';
    case IPHONE = 'IPHONE';
    case MAIN = 'MAIN';
    case WORK = 'WORK';
}
