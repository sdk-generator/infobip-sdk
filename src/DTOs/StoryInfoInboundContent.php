<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class StoryInfoInboundContent extends DTO
{
    public string $id;

    public string $url;
}
