<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundContentType;
use \SDKRuntime\Attributes\{Format, Length};
use \SDKRuntime\Models\DTO;

final class N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundUserFeedbackContent extends DTO
{
    public N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundContentType $type;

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
