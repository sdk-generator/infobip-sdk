<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PinType;
use \SDKRuntime\Attributes\{Format, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class CreateSmsOrVoiceMessageRequest extends DTO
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
