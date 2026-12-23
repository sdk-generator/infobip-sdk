<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoChinguOutboundCarouselCommerceFreeFormContentElements;
use \InfobipSDK\Enums\KakaoChinguOutboundContentType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguOutboundCarouselCommerceFreeFormContent extends DTO
{
    #[Required]
    public KakaoChinguOutboundContentType $type;

    #[Items(min: 0, max: 6)]
    public KakaoChinguOutboundCarouselCommerceFreeFormContentElements $elements;

    public CarouselCommerceHead $head;

    public CarouselTail $tail;
}
