<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5LineOnOutboundContentType;
use \SDKRuntime\Attributes\{Discriminator, Length};
use \SDKRuntime\Models\DTO;

final class N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5LineOutboundNotificationContent extends DTO
{
    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5LineOnOutboundContentType $type;

    #[Length(min: 0, max: 400)]
    public string $altText;

    #[Discriminator('type', ['BUBBLE' => N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5BubbleContainer::class, 'CAROUSEL' => N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5CarouselContainer::class])]
    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5BubbleContainer|N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5CarouselContainer $contents;
}
