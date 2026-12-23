<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class C3b21d2ffef2552e10577daa67c904ac80618665b001ef386a4faefc515e78f3IndiaDltOptions extends DTO
{
    #[Length(min: 0, max: 30)]
    public string $contentTemplateId;

    #[Length(min: 0, max: 30)]
    public string $principalEntityId;

    #[Length(min: 0, max: 255)]
    public string $teleMarketerId;
}
