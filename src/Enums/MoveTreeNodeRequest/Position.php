<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\MoveTreeNodeRequest;

enum Position: string
{
    case ABOVE = 'ABOVE';
    case APPEND = 'APPEND';
    case BELOW = 'BELOW';
}
