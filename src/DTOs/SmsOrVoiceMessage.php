<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Messages\Get\RegionalOptions;
use \InfobipSDK\Enums\PinType;
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class SmsOrVoiceMessage extends DTO
{
    public string $applicationId;

    #[RequestOnly]
    public string $language;

    public string $messageId;

    public string $messageText;

    #[Format('int32')]
    public int $pinLength;

    public string $pinPlaceholder;

    public PinType $pinType;

    public RegionalOptions $regional;

    public string $repeatDTMF;

    public string $senderId;

    public float $speechRate;

    #[RequestOnly]
    public string $voiceName;
}
