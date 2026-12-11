<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Emergency Service address direction.
 *
 * Used by:
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.Direction
 */
enum DirectionEnum: string
{
    case EAST = 'EAST';
    case NORTH = 'NORTH';
    case SOUTH = 'SOUTH';
    case WEST = 'WEST';
}
