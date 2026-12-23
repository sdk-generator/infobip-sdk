<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundResponseButtonContent extends DTO
{
    public N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundContentType $type;

    #[Length(min: 1)]
    public string $buttonText;

    #[Length(min: 1)]
    public string $buttonType;

    #[Length(min: 1)]
    public string $eventName;

    public string $submitTime;

    #[Length(min: 1)]
    public string $trackingId;
}
