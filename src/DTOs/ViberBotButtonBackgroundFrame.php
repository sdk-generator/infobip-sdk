<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Pattern, Range};
use \SDKRuntime\Models\DTO;

final class ViberBotButtonBackgroundFrame extends DTO
{
    #[Pattern('^[#]([A-Fa-f0-9]{6})$')]
    public string $borderColor;

    #[Format('int32'), Range(min: 0, max: 10)]
    public int $borderWidth;

    #[Format('int32'), Range(min: 0, max: 10)]
    public int $cornerRadius;
}
