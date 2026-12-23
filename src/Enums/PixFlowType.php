<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PixFlowType: string
{
    case APPSWITCH = 'APPSWITCH';
    case COPYPASTE = 'COPYPASTE';
    case REDIRECT = 'REDIRECT';
}
