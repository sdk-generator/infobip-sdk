<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CarouselFreeFormElementArray;
use \InfobipSDK\Enums\KakaoChinguOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguOutboundCarouselFreeFormContent extends DTO
{
    #[Required]
    public KakaoChinguOutboundContentType $type;

    #[Required, Length(min: 2, max: 6)]
    public CarouselFreeFormElementArray $elements;

    public CarouselFreeFormHead $head;

    public CarouselTail $tail;
}
