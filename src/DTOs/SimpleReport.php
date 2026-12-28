<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\SimpleReport\Message;
use \InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post\Price;
use \InfobipSDK\Enums\Webhooks\ReceiveOmniFailoverInboundMessages\Post\SimpleReport\IntegrationTypeIntegrationType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class SimpleReport extends DTO
{
    #[RequestOnly]
    public IntegrationTypeIntegrationType $integrationType;

    public Message $message;

    #[RequestOnly]
    public string $callbackData;

    #[RequestOnly]
    public string $from;

    #[RequestOnly]
    public string $messageId;

    #[RequestOnly]
    public string $pairedMessageId;

    #[RequestOnly]
    public Price $price;

    #[RequestOnly]
    public string $receivedAt;

    #[RequestOnly]
    public string $to;
}
