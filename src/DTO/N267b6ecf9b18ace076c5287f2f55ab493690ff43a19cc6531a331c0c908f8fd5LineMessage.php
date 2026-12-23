<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5LineMessageDestinations;
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5LineMessage extends DTO
{
    #[Discriminator('type', ['LINE_NOTIFICATION' => N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5LineOutboundNotificationContent::class]), Required]
    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5LineOutboundNotificationContent $content;

    #[Required, Items(min: 1)]
    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5LineMessageDestinations $destinations;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5MsisdnMessageFailoverOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Webhooks $webhooks;
}
