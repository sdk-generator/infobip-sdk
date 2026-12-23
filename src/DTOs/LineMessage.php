<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LineMessageDestinations;
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class LineMessage extends DTO
{
    #[Discriminator('type', ['LINE_NOTIFICATION' => LineOutboundNotificationContent::class]), Required]
    public LineOutboundNotificationContent $content;

    #[Required, Items(min: 1)]
    public LineMessageDestinations $destinations;

    public MsisdnMessageFailoverOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;

    public Webhooks3 $webhooks;
}
