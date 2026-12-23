<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LineOnOutboundContentType;
use \SDKRuntime\Attributes\{Discriminator, Length};
use \SDKRuntime\Models\DTO;

final class LineOutboundNotificationContent extends DTO
{
    public LineOnOutboundContentType $type;

    #[Length(min: 0, max: 400)]
    public string $altText;

    #[Discriminator('type', ['BUBBLE' => BubbleContainer::class, 'CAROUSEL' => CarouselContainer::class])]
    public BubbleContainer|CarouselContainer $contents;
}
