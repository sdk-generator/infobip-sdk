<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The level of block configuration. If the value is <code>CUSTOM_NOT_EDITABLE</code>, then the value is not manageable by API.
 *
 * Used by:
 * - 7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.BlockLevelResponse
 */
enum BlockLevelResponseEnum: string
{
    case CUSTOMNOTEDITABLE = 'CUSTOM_NOT_EDITABLE';
    case FROMANYSENDER = 'FROM_ANY_SENDER';
    case FROMSENDER = 'FROM_SENDER';
}
