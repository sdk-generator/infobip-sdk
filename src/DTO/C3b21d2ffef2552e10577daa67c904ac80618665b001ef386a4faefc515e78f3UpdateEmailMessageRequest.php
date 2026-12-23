<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\C3b21d2ffef2552e10577daa67c904ac80618665b001ef386a4faefc515e78f3PinType;
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class C3b21d2ffef2552e10577daa67c904ac80618665b001ef386a4faefc515e78f3UpdateEmailMessageRequest extends DTO
{
    public int $emailTemplateId;

    public string $from;

    public string $landingPageId;

    #[RequestOnly, Format('int32')]
    public int $pinLength;

    #[RequestOnly]
    public C3b21d2ffef2552e10577daa67c904ac80618665b001ef386a4faefc515e78f3PinType $pinType;
}
