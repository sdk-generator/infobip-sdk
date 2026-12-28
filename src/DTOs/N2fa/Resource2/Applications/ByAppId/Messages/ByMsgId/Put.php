<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Messages\ByMsgId;

use \InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Messages\Get\RegionalOptions;
use \InfobipSDK\Enums\PinType;
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class Put extends DTO
{
    #[RequestOnly]
    public string $language;

    #[RequestOnly]
    public string $messageText;

    #[RequestOnly, Format('int32')]
    public int $pinLength;

    #[RequestOnly]
    public PinType $pinType;

    #[RequestOnly]
    public RegionalOptions $regional;

    #[RequestOnly]
    public string $repeatDTMF;

    #[RequestOnly]
    public string $senderId;

    #[RequestOnly]
    public float $speechRate;

    #[RequestOnly]
    public string $voiceName;
}
