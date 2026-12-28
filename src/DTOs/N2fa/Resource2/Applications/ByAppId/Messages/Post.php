<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Messages;

use \InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Messages\Get\RegionalOptions;
use \InfobipSDK\Enums\PinType;
use \SDKRuntime\Attributes\{Format, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[RequestOnly]
    public string $language;

    #[RequestOnly, Required]
    public string $messageText;

    #[RequestOnly, Format('int32')]
    public int $pinLength;

    #[RequestOnly, Required]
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
