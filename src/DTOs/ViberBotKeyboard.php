<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\InputFieldState;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ViberBotKeyboard extends DTO
{
    public InputFieldState $actionBarState;

    #[Pattern('^[#]([A-Fa-f0-9]{6})$')]
    public string $backgroundColor;

    #[Required]
    public ViberBotButtonGrid $buttonGrid;

    public ViberBotKeyboardDisplay $keyboardDisplay;
}
