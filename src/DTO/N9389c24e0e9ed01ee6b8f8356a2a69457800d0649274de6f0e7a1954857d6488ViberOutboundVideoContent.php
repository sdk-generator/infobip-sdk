<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberOutboundContentType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberOutboundVideoContent extends DTO
{
    #[Required]
    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberOutboundContentType $type;

    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ButtonWithOptionalAction $button;

    #[Length(min: 1, max: 30)]
    public string $buttonTitle;

    public string $mediaDuration;

    #[Pattern(''), Length(min: 0, max: 1000)]
    public string $mediaUrl;

    #[Length(min: 1, max: 1000)]
    public string $text;

    #[Pattern(''), Length(min: 0, max: 1000)]
    public string $thumbnailUrl;
}
