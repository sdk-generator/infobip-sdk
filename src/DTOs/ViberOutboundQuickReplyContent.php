<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{ViberOutboundContentType, ViberQuickReplyOptionsStyle};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ViberOutboundQuickReplyContent extends DTO
{
    #[Required]
    public ViberOutboundContentType $type;

    #[Required, Length(min: 2, max: 10)]
    public Strings $options;

    public ViberQuickReplyOptionsStyle $optionsStyle;

    #[Required, Length(min: 0, max: 85)]
    public string $text;
}
