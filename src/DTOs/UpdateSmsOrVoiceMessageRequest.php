<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PinType;
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class UpdateSmsOrVoiceMessageRequest extends DTO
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
    public RegionalOptions15 $regional;

    #[RequestOnly]
    public string $repeatDTMF;

    #[RequestOnly]
    public string $senderId;

    #[RequestOnly]
    public float $speechRate;

    #[RequestOnly]
    public string $voiceName;
}
