<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Size of the bubble, ranging from nano to giga.
 *
 * Used by:
 * - 267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5.BubbleSize
 * - 53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.BubbleSize
 */
enum BubbleSizeEnum: string
{
    case GIGA = 'GIGA';
    case KILO = 'KILO';
    case MEGA = 'MEGA';
    case MICRO = 'MICRO';
    case NANO = 'NANO';
}
