<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Integers;
use \InfobipSDK\Enums\{ViberBotTextHorizontalAlign, ViberBotTextSize, ViberBotTextVerticalAlign};
use \SDKRuntime\Attributes\{Format, Pattern, Range};
use \SDKRuntime\Models\DTO;

final class ViberBotButtonText extends DTO
{
    #[Pattern('^[#]([A-Fa-f0-9]{6})$')]
    public string $backgroundGradientColor;

    public ViberBotTextHorizontalAlign $horizontalAlign;

    #[Format('int32'), Range(min: 0, max: 100)]
    public int $opacity;

    public Integers $paddings;

    public bool $shouldFit;

    public ViberBotTextSize $size;

    public string $text;

    public ViberBotTextVerticalAlign $verticalAlign;
}
