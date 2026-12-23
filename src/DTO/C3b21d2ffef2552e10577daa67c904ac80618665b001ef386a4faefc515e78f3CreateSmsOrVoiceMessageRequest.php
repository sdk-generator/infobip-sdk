<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\C3b21d2ffef2552e10577daa67c904ac80618665b001ef386a4faefc515e78f3PinType;
use \SDKRuntime\Attributes\{Format, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class C3b21d2ffef2552e10577daa67c904ac80618665b001ef386a4faefc515e78f3CreateSmsOrVoiceMessageRequest extends DTO
{
    #[RequestOnly]
    public string $language;

    #[RequestOnly, Required]
    public string $messageText;

    #[RequestOnly, Format('int32')]
    public int $pinLength;

    #[RequestOnly, Required]
    public C3b21d2ffef2552e10577daa67c904ac80618665b001ef386a4faefc515e78f3PinType $pinType;

    #[RequestOnly]
    public C3b21d2ffef2552e10577daa67c904ac80618665b001ef386a4faefc515e78f3RegionalOptions $regional;

    #[RequestOnly]
    public string $repeatDTMF;

    #[RequestOnly]
    public string $senderId;

    #[RequestOnly]
    public float $speechRate;

    #[RequestOnly]
    public string $voiceName;
}
