<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveWhatsappDeliveryReports\Post;

use \InfobipSDK\DTOs\DlrContact;
use \InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post\Price;
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class DeliveryReport extends DTO
{
    #[RequestOnly]
    public string $bulkId;

    #[RequestOnly]
    public DlrContact $contact;

    #[RequestOnly]
    public string $doneAt;

    #[RequestOnly]
    public Error $error;

    #[RequestOnly, Format('int32')]
    public int $messageCount;

    #[RequestOnly]
    public string $messageId;

    #[RequestOnly]
    public Price $price;

    #[RequestOnly]
    public string $sentAt;

    #[RequestOnly]
    public Status $status;

    #[RequestOnly]
    public string $to;
}
