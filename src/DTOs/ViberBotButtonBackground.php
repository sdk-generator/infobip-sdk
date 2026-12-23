<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ViberBotBackgroundMediaType, ViberBotMediaScaleType};
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class ViberBotButtonBackground extends DTO
{
    #[Pattern('^[#]([A-Fa-f0-9]{6})$')]
    public string $color;

    public ViberBotButtonBackgroundFrame $frame;

    public bool $gifLoop;

    public ViberBotMediaScaleType $mediaScaleType;

    public ViberBotBackgroundMediaType $mediaType;

    public string $mediaUrl;
}
