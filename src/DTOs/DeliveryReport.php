<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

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
    public Error2 $error;

    #[RequestOnly, Format('int32')]
    public int $messageCount;

    #[RequestOnly]
    public string $messageId;

    #[RequestOnly]
    public Price4 $price;

    #[RequestOnly]
    public string $sentAt;

    #[RequestOnly]
    public Status3 $status;

    #[RequestOnly]
    public string $to;
}
