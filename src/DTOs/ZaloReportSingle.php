<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\ReceiveOutboundZaloDeliveryReports\Post\Price;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ZaloReportSingle extends DTO
{
    public string $applicationId;

    #[Required]
    public string $bulkId;

    public string $callbackData;

    #[Required]
    public string $channel;

    public string $doneAt;

    public string $entityId;

    public ErrorReport $error;

    public string $mccMnc;

    #[Format('int32')]
    public int $messageCount;

    #[Required]
    public string $messageId;

    public Price $price;

    public string $sentAt;

    public Status $status;

    #[Required]
    public string $to;
}
