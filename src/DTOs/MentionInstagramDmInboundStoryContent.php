<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\InstagramDmInboundContentType;
use \SDKRuntime\Models\DTO;

final class MentionInstagramDmInboundStoryContent extends DTO
{
    public InstagramDmInboundContentType $type;

    public string $url;
}
