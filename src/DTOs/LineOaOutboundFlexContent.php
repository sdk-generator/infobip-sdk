<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\LineOa\Resource1\Logs\Get\{BubbleContainer, CarouselContainer};
use \InfobipSDK\Enums\LineOaOutboundContentType;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaOutboundFlexContent extends DTO
{
    #[Required]
    public LineOaOutboundContentType $type;

    #[Required, Length(min: 0, max: 400)]
    public string $altText;

    #[Discriminator('type', ['BUBBLE' => BubbleContainer::class, 'CAROUSEL' => CarouselContainer::class]), Required]
    public BubbleContainer|CarouselContainer $contents;
}
