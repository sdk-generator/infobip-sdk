<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11LineDataType,
    E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11TimeUnit
};
use \SDKRuntime\Attributes\{Discriminator, Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11LineData extends DTO
{
    public string $altText;

    #[Discriminator('type', ['BUBBLE' => E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11BubbleFlexContainer::class, 'CAROUSEL' => E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11CarouselFlexContainer::class])]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11BubbleFlexContainer|E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11CarouselFlexContainer $contents;

    #[RequestOnly]
    public int $duration;

    #[RequestOnly]
    public string $packageId;

    #[RequestOnly]
    public string $stickerId;

    #[RequestOnly]
    public string $text;

    #[RequestOnly]
    public string $thumbnailUrl;

    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11LineDataType $type;

    #[RequestOnly]
    public string $url;

    #[RequestOnly, Format('int32')]
    public int $validityPeriod;

    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11TimeUnit $validityPeriodTimeUnit;
}
