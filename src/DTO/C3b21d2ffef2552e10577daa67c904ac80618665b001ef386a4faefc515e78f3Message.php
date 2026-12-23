<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\C3b21d2ffef2552e10577daa67c904ac80618665b001ef386a4faefc515e78f3PinType;
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class C3b21d2ffef2552e10577daa67c904ac80618665b001ef386a4faefc515e78f3Message extends DTO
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

    public C3b21d2ffef2552e10577daa67c904ac80618665b001ef386a4faefc515e78f3PinType $pinType;

    public C3b21d2ffef2552e10577daa67c904ac80618665b001ef386a4faefc515e78f3RegionalOptions $regional;

    public string $repeatDTMF;

    public string $senderId;

    public float $speechRate;

    public string $voiceName;
}
