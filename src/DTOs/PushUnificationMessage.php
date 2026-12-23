<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PushUnificationMessageDestinations;
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class PushUnificationMessage extends DTO
{
    #[Discriminator('type', ['IMAGE' => PushOutboundImageContent::class, 'TEXT' => PushOutboundTextContent::class]), Required]
    public PushOutboundImageContent|PushOutboundTextContent $content;

    #[Required, Items(min: 1)]
    public PushUnificationMessageDestinations $destinations;

    public PushUnificationMessageOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;

    public Webhooks10 $webhooks;
}
