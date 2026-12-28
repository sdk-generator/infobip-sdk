<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ViberCarouselCardArray;
use \InfobipSDK\Enums\ViberOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ViberOutboundCarouselContent extends DTO
{
    #[Required]
    public ViberOutboundContentType $type;

    #[Required, Length(min: 2, max: 10)]
    public ViberCarouselCardArray $cards;

    #[Required, Length(min: 0, max: 1000)]
    public string $text;
}
