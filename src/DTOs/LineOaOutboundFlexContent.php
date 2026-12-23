<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LineOaOutboundContentType;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaOutboundFlexContent extends DTO
{
    #[Required]
    public LineOaOutboundContentType $type;

    #[Length(min: 0, max: 400)]
    public string $altText;

    #[Discriminator('type', ['BUBBLE' => BubbleContainer2::class, 'CAROUSEL' => CarouselContainer2::class])]
    public BubbleContainer2|CarouselContainer2 $contents;
}
