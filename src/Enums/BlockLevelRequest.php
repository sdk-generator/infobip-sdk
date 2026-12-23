<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum BlockLevelRequest: string
{
    case FROMANYSENDER = 'FROM_ANY_SENDER';
    case FROMSENDER = 'FROM_SENDER';
}
