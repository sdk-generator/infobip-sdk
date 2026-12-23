<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\ZaloInboundContentType;
use \SDKRuntime\Attributes\{Format, Length};
use \SDKRuntime\Models\DTO;

final class ZaloInboundUserFeedbackContent extends DTO
{
    public ZaloInboundContentType $type;

    #[Length(min: 1)]
    public string $eventName;

    public Strings $feedbacks;

    #[Length(min: 1)]
    public string $msgId;

    public string $note;

    #[Format('int32')]
    public int $rate;

    public string $submitTime;

    #[Length(min: 1)]
    public string $trackingId;
}
