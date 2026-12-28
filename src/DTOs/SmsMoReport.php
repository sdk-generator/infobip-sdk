<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class SmsMoReport extends DTO
{
    public string $applicationId;

    public string $callbackData;

    public string $campaignReferenceId;

    public string $cleanText;

    public string $entityId;

    public string $from;

    public string $keyword;

    public string $messageId;

    public MoPrice $price;

    public string $receivedAt;

    #[Format('int32')]
    public int $smsCount;

    public string $text;

    public string $to;
}
