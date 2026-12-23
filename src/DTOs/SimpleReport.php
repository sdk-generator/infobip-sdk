<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\SimpleReport\Message;
use \InfobipSDK\Enums\SimpleReportIntegrationType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class SimpleReport extends DTO
{
    #[RequestOnly]
    public SimpleReportIntegrationType $integrationType;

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
    public Price4 $price;

    #[RequestOnly]
    public string $receivedAt;

    #[RequestOnly]
    public string $to;
}
