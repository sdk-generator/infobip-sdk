<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Integers;
use \InfobipSDK\Enums\{
    N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotTextHorizontalAlign,
    N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotTextSize,
    N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotTextVerticalAlign
};
use \SDKRuntime\Attributes\{Format, Pattern, Range};
use \SDKRuntime\Models\DTO;

final class N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotButtonText extends DTO
{
    #[Pattern('^[#]([A-Fa-f0-9]{6})$')]
    public string $backgroundGradientColor;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotTextHorizontalAlign $horizontalAlign;

    #[Format('int32'), Range(min: 0, max: 100)]
    public int $opacity;

    public Integers $paddings;

    public bool $shouldFit;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotTextSize $size;

    public string $text;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotTextVerticalAlign $verticalAlign;
}
