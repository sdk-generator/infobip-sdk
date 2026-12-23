<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\InstagramDmOutboundContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class InstagramDmOutboundImageContent extends DTO
{
    public InstagramDmOutboundContentType $type;

    #[Length(min: 0, max: 1000)]
    public string $url;
}
