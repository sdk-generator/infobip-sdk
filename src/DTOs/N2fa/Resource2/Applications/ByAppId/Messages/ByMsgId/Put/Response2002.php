<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Messages\ByMsgId\Put;

use \InfobipSDK\DTOs\RegionalOptions15;
use \InfobipSDK\Enums\PinType;
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class Response2002 extends DTO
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
