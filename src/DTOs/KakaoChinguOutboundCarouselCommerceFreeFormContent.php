<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CarouselCommerceFreeFormElementArray;
use \InfobipSDK\Enums\KakaoChinguOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguOutboundCarouselCommerceFreeFormContent extends DTO
{
    #[Required]
    public KakaoChinguOutboundContentType $type;

    #[Required, Length(min: 0, max: 6)]
    public CarouselCommerceFreeFormElementArray $elements;

    public CarouselCommerceHead $head;

    public CarouselTail $tail;
}
