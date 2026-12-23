<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\C3b21d2ffef2552e10577daa67c904ac80618665b001ef386a4faefc515e78f3PinType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class C3b21d2ffef2552e10577daa67c904ac80618665b001ef386a4faefc515e78f3CreateEmailMessageRequest extends DTO
{
    #[Required]
    public int $emailTemplateId;

    public string $from;

    public string $landingPageId;

    #[Format('int32')]
    public int $pinLength;

    public C3b21d2ffef2552e10577daa67c904ac80618665b001ef386a4faefc515e78f3PinType $pinType;
}
