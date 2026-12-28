<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Sms\Resource1\Logs\Get;

use \InfobipSDK\DTOs\{LogError, LogPrice, LogStatus};
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class Log extends DTO
{
    public string $applicationId;

    #[ResponseOnly]
    public string $bulkId;

    public string $campaignReferenceId;

    #[ResponseOnly]
    public string $doneAt;

    public string $entityId;

    public LogError $error;

    #[ResponseOnly]
    public string $from;

    #[ResponseOnly]
    public string $mccMnc;

    #[ResponseOnly]
    public string $messageId;

    public LogPrice $price;

    #[ResponseOnly]
    public string $sentAt;

    #[ResponseOnly]
    public int $smsCount;

    public LogStatus $status;

    #[ResponseOnly]
    public string $text;

    #[ResponseOnly]
    public string $to;
}
