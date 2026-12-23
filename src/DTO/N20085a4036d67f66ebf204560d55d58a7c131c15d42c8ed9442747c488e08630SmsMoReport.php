<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsMoReport extends DTO
{
    public string $applicationId;

    public string $callbackData;

    public string $campaignReferenceId;

    public string $cleanText;

    public string $entityId;

    public string $from;

    public string $keyword;

    public string $messageId;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630MoPrice $price;

    public string $receivedAt;

    #[Format('int32')]
    public int $smsCount;

    public string $text;

    public string $to;
}
