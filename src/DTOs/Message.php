<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\CreateSmsOrVoiceMessageRequest\RegionalOptions;
use \InfobipSDK\Enums\PinType;
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class Message extends DTO
{
    public string $applicationId;

    public int $emailTemplateId;

    public string $from;

    public string $landingPageId;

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

    public string $voiceName;
}
