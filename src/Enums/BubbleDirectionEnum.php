<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Text directionality and the direction in which components are placed in horizontal boxes.
 *
 * Used by:
 * - 267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5.BubbleDirection
 * - 53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.ContainerDirection
 * - e204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11.BubbleDirection
 */
enum BubbleDirectionEnum: string
{
    case LEFTTORIGHT = 'LEFT_TO_RIGHT';
    case RIGHTTOLEFT = 'RIGHT_TO_LEFT';
}
