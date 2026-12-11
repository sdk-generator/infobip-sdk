<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Style of the text, either normal or italic.
 *
 * Used by:
 * - 267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5.TextStyle
 * - 53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.TextStyle
 */
enum TextStyleEnum: string
{
    case ITALIC = 'ITALIC';
    case NORMAL = 'NORMAL';
}
