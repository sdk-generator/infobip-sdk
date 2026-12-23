<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483MoReportResultCustomPayload;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483MoReportResult extends DTO
{
    #[Required]
    public string $applicationCode;

    public string $bulkId;

    public string $callbackData;

    #[Required]
    public string $cleanText;

    public C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483MoReportResultCustomPayload $customPayload;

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
