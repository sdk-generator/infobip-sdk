<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LineDataType;
use \InfobipSDK\Enums\Omni\Resource1\Advanced\Post\TimeUnit;
use \SDKRuntime\Attributes\{Discriminator, Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class LineData extends DTO
{
    public string $altText;

    #[Discriminator('type', ['BUBBLE' => BubbleFlexContainer::class, 'CAROUSEL' => CarouselFlexContainer::class])]
    public BubbleFlexContainer|CarouselFlexContainer $contents;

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

    public LineDataType $type;

    #[RequestOnly]
    public string $url;

    #[RequestOnly, Format('int32')]
    public int $validityPeriod;

    #[RequestOnly]
    public TimeUnit $validityPeriodTimeUnit;
}
