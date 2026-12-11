<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Aspect ratio of column thumbnail images.
 *
 * Used by:
 * - 53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.AspectRatio
 */
enum AspectRatioEnum: string
{
    case RECTANGLE = 'RECTANGLE';
    case SQUARE = 'SQUARE';
}
