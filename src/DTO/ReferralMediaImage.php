<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MessagesApiTemplateCarouselCardHeaderType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class ReferralMediaImage extends DTO
{
    public MessagesApiTemplateCarouselCardHeaderType $type;

    #[RequestOnly]
    public string $url;
}
