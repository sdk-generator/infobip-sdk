<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Address;

enum Direction: string
{
    case EAST = 'EAST';
    case NORTH = 'NORTH';
    case SOUTH = 'SOUTH';
    case WEST = 'WEST';
}
