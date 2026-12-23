<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{MMSMoReportGroup, MMSMoReportMessage};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class MMSMoReport extends DTO
{
    public string $applicationId;

    public string $callbackData;

    public string $entityId;

    public string $from;

    public MMSMoReportGroup $group;

    public MMSMoReportMessage $message;

    public string $messageId;

    #[Format('int32')]
    public int $mmsCount;

    public Price9 $price;

    public string $receivedAt;

    public string $subject;

    public string $to;

    public string $userAgent;
}
