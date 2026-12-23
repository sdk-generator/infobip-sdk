<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MoReportResultCustomPayload;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MoReportResult extends DTO
{
    #[Required]
    public string $applicationCode;

    public string $bulkId;

    public string $callbackData;

    #[Required]
    public string $cleanText;

    public MoReportResultCustomPayload $customPayload;

    #[Required]
    public string $from;

    public string $initialMessageId;

    public string $keyword;

    #[Required]
    public string $messageId;

    public string $pairedMessageId;

    #[Required]
    public string $receivedAt;

    public string $subscriberId;

    #[Required]
    public string $text;

    #[Required]
    public string $to;
}
