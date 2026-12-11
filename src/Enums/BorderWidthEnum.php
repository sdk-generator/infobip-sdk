<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Width of the box border.
 *
 * Used by:
 * - 53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.BorderWidth
 */
enum BorderWidthEnum: string
{
    case BOLD = 'BOLD';
    case LIGHT = 'LIGHT';
    case MEDIUM = 'MEDIUM';
    case NONE = 'NONE';
    case NORMAL = 'NORMAL';
    case SEMIBOLD = 'SEMI_BOLD';
}
