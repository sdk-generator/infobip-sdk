<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class AdvancedWebhooksWithSeen2 extends DTO
{
    #[Length(min: 0, max: 4000)]
    public string $callbackData;

    public string $contentType;

    public AdvancedMessageDeliveryReporting $delivery;

    public SeenStatusReporting $seen;
}
