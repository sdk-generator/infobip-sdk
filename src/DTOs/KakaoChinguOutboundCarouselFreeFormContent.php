<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoChinguOutboundCarouselFreeFormContentElements;
use \InfobipSDK\Enums\KakaoChinguOutboundContentType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguOutboundCarouselFreeFormContent extends DTO
{
    #[Required]
    public KakaoChinguOutboundContentType $type;

    #[Items(min: 2, max: 6)]
    public KakaoChinguOutboundCarouselFreeFormContentElements $elements;

    public CarouselFreeFormHead $head;

    public CarouselTail $tail;
}
