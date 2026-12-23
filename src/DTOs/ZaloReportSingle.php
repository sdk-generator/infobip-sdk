<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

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

    public Price3 $price;

    public string $sentAt;

    public Status2 $status;

    #[Required]
    public string $to;
}
