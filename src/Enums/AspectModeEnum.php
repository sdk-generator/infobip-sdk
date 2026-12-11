<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Display style used when the aspect ratio of an image differs from the requested aspect ratio.
 *
 * Used by:
 * - 267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5.AspectMode
 * - 53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.AspectMode
 * - e204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11.AspectMode
 */
enum AspectModeEnum: string
{
    case COVER = 'COVER';
    case FIT = 'FIT';
}
