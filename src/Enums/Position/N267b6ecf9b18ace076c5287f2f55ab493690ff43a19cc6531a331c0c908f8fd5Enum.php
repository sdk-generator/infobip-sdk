<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Position;

/**
 * Reference used when positioning a component, either relative to the previous component or absolute to the top left of the parent element.
 *
 * Used by:
 * - 267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5.Position
 * - 53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.Position
 */
enum N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Enum: string
{
    case ABSOLUTE = 'ABSOLUTE';
    case RELATIVE = 'RELATIVE';
}
