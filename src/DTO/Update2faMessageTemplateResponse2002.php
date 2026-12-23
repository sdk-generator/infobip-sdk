<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\PinType;
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class Update2faMessageTemplateResponse2002 extends DTO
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

    public RegionalOptions15 $regional;

    public string $repeatDTMF;

    public string $senderId;

    public float $speechRate;

    #[RequestOnly]
    public string $voiceName;
}
