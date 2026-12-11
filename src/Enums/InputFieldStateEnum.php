<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Customize the keyboard input field
 *
 * Used by:
 * - 14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cb.InputFieldState
 */
enum InputFieldStateEnum: string
{
    case HIDDEN = 'HIDDEN';
    case MINIMIZED = 'MINIMIZED';
    case REGULAR = 'REGULAR';
}
