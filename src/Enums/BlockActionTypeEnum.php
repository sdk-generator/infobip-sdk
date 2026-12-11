<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Block type.
 *
 * Used by:
 * - 7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.BlockActionType
 * - 7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.BlockLevelRequest
 */
enum BlockActionTypeEnum: string
{
    case FROMANYSENDER = 'FROM_ANY_SENDER';
    case FROMSENDER = 'FROM_SENDER';
}
