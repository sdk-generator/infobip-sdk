<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Font size.
 *
 * Used by:
 * - 53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.Size
 * - e204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11.Size
 */
enum SizeEnum: string
{
    case LG = 'LG';
    case MD = 'MD';
    case SM = 'SM';
    case XL = 'XL';
    case XS = 'XS';
    case XXL = 'XXL';
    case XXS = 'XXS';
    case XXXL = 'XXXL';
    case XXXXL = 'XXXXL';
    case XXXXXL = 'XXXXXL';
}
