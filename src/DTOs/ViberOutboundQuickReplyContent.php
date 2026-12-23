<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{ViberOutboundContentType, ViberQuickReplyOptionsStyle};
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class ViberOutboundQuickReplyContent extends DTO
{
    #[Required]
    public ViberOutboundContentType $type;

    #[Items(min: 2, max: 10)]
    public Strings $options;

    public ViberQuickReplyOptionsStyle $optionsStyle;

    #[Length(min: 0, max: 85)]
    public string $text;
}
