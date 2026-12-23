<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MoReportIntegrationType;
use \SDKRuntime\Attributes\{Discriminator, RequestOnly};
use \SDKRuntime\Models\DTO;

final class MoReport extends DTO
{
    #[RequestOnly]
    public MoReportIntegrationType $integrationType;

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
    public Price4 $price;

    #[RequestOnly]
    public string $receivedAt;

    #[RequestOnly]
    public string $to;
}
