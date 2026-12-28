<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FacebookMtQuickReplyContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TextFacebookMtQuickReply extends DTO
{
    public FacebookMtQuickReplyContentType $type;

    public string $imageUrl;

    #[Required, Length(min: 0, max: 1000)]
    public string $payload;

    #[Required, Length(min: 0, max: 20)]
    public string $title;
}
