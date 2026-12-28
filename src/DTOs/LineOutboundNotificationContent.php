<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Line\Resource1\Messages\Post\{BubbleContainer, CarouselContainer};
use \InfobipSDK\Enums\LineOnOutboundContentType;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOutboundNotificationContent extends DTO
{
    public LineOnOutboundContentType $type;

    #[Required, Length(min: 0, max: 400)]
    public string $altText;

    #[Discriminator('type', ['BUBBLE' => BubbleContainer::class, 'CAROUSEL' => CarouselContainer::class]), Required]
    public BubbleContainer|CarouselContainer $contents;
}
