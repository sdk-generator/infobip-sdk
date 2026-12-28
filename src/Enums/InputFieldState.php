<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum InputFieldState: string
{
    case HIDDEN = 'HIDDEN';
    case MINIMIZED = 'MINIMIZED';
    case REGULAR = 'REGULAR';
}
