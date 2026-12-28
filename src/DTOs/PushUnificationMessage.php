<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PushUnificationMessage\Destinations;
use \InfobipSDK\DTOs\Push\Resource3\Messages\Post\Webhooks;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class PushUnificationMessage extends DTO
{
    #[Discriminator('type', ['IMAGE' => PushOutboundImageContent::class, 'TEXT' => PushOutboundTextContent::class]), Required]
    public PushOutboundImageContent|PushOutboundTextContent $content;

    #[Required, Length(min: 1)]
    public Destinations $destinations;

    public PushUnificationMessageOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;

    public Webhooks $webhooks;
}
