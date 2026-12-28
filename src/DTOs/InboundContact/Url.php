<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\InboundContact;

use \SDKRuntime\Models\DTO;

final class Url extends DTO
{
    public string $type;

    public string $url;
}
