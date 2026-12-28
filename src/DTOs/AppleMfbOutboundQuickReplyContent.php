<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\QuickReplyItemArray;
use \InfobipSDK\Enums\AppleMfbOutboundAppClipContentType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundQuickReplyContent extends DTO
{
    #[Required]
    public AppleMfbOutboundAppClipContentType $type;

    #[Required, Length(min: 2, max: 5)]
    public QuickReplyItemArray $items;

    #[Pattern('^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$')]
    public string $requestIdentifier;

    #[Required, Length(min: 0, max: 200)]
    public string $summaryText;
}
