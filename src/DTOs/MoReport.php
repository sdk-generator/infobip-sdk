<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post\{Price, TextMessage};
use \InfobipSDK\Enums\Webhooks\ReceiveOmniFailoverInboundMessages\Post\MoReport\IntegrationTypeIntegrationType;
use \SDKRuntime\Attributes\{Discriminator, RequestOnly};
use \SDKRuntime\Models\DTO;

final class MoReport extends DTO
{
    #[RequestOnly]
    public IntegrationTypeIntegrationType $integrationType;

    #[Discriminator('type', ['FILE' => FileMessage::class, 'TEXT' => TextMessage::class]), RequestOnly]
    public FileMessage|TextMessage $message;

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
