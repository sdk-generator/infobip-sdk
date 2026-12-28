<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FacebookInboundContentType;
use \SDKRuntime\Models\DTO;

final class FacebookInboundPostbackContent extends DTO
{
    public FacebookInboundContentType $type;

    public string $payload;

    public string $title;
}
