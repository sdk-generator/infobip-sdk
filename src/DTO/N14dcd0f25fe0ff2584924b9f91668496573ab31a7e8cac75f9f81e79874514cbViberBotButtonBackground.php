<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotBackgroundMediaType,
    N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotMediaScaleType
};
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotButtonBackground extends DTO
{
    #[Pattern('^[#]([A-Fa-f0-9]{6})$')]
    public string $color;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotButtonBackgroundFrame $frame;

    public bool $gifLoop;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotMediaScaleType $mediaScaleType;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotBackgroundMediaType $mediaType;

    public string $mediaUrl;
}
