<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\ZaloInboundContentType;
use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class ZaloInboundUserFeedbackContent extends DTO
{
    public ZaloInboundContentType $type;

    #[Required, Length(min: 1)]
    public string $eventName;

    public Strings $feedbacks;

    #[Required, Length(min: 1)]
    public string $msgId;

    public string $note;

    #[Required, Format('int32')]
    public int $rate;

    #[Required]
    public string $submitTime;

    #[Required, Length(min: 1)]
    public string $trackingId;
}
