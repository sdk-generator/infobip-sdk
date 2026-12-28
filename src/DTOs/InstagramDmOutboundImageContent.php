<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\InstagramDmOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InstagramDmOutboundImageContent extends DTO
{
    public InstagramDmOutboundContentType $type;

    #[Required, Length(min: 0, max: 1000)]
    public string $url;
}
