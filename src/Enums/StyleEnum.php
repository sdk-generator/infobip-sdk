<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Style of the button.
 *
 * Used by:
 * - 53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.Style
 * - e204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11.Style
 */
enum StyleEnum: string
{
    case LINK = 'LINK';
    case PRIMARY = 'PRIMARY';
    case SECONDARY = 'SECONDARY';
}
