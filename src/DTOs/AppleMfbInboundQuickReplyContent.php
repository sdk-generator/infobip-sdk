<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\AppleMfbInboundAuthContent\Context;
use \InfobipSDK\Enums\AppleMfbInboundAuthContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundQuickReplyContent extends DTO
{
    #[Required]
    public AppleMfbInboundAuthContentType $type;

    #[Required]
    public Context $context;

    #[Required]
    public QuickReplySelectedItem $quickReplySelectedItem;

    #[Required, Length(min: 1)]
    public string $requestIdentifier;
}
