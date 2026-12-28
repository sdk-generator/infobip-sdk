<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Messenger\Resource1\Messages\Post;

use \InfobipSDK\DTOs\{AdvancedMessageDeliveryReporting, SeenStatusReporting};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class AdvancedWebhooksWithSeen extends DTO
{
    #[Length(min: 0, max: 4000)]
    public string $callbackData;

    public string $contentType;

    public AdvancedMessageDeliveryReporting $delivery;

    public SeenStatusReporting $seen;
}
