<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\InstagramDmInboundContentType;
use \SDKRuntime\Models\DTO;

final class InstagramDmInboundPostbackContent extends DTO
{
    public InstagramDmInboundContentType $type;

    public string $mid;

    public string $payload;

    public string $title;
}
