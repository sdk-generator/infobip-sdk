<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class MessagesApiWebhooks extends DTO
{
    #[Length(min: 0, max: 4000)]
    public string $callbackData;

    public string $contentType;

    public MessagesApiDelivery $delivery;

    public SeenStatusReporting $seen;
}
