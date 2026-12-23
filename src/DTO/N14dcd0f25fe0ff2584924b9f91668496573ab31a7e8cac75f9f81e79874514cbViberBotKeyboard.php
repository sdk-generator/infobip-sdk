<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbInputFieldState;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotKeyboard extends DTO
{
    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbInputFieldState $actionBarState;

    #[Pattern('^[#]([A-Fa-f0-9]{6})$')]
    public string $backgroundColor;

    #[Required]
    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotButtonGrid $buttonGrid;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotKeyboardDisplay $keyboardDisplay;
}
