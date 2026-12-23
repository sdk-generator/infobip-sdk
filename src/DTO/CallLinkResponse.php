<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CallLinkResponse extends DTO
{
    public string $id;

    public string $url;
}
