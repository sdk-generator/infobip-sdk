<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Pattern, Range};
use \SDKRuntime\Models\DTO;

final class N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotButtonBackgroundFrame extends DTO
{
    #[Pattern('^[#]([A-Fa-f0-9]{6})$')]
    public string $borderColor;

    #[Format('int32'), Range(min: 0, max: 10)]
    public int $borderWidth;

    #[Format('int32'), Range(min: 0, max: 10)]
    public int $cornerRadius;
}
