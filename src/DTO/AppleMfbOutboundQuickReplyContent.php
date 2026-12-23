<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\AppleMfbOutboundQuickReplyContentItems;
use \InfobipSDK\Enums\AppleMfbOutboundMessageContentType;
use \SDKRuntime\Attributes\{Items, Length, Pattern};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundQuickReplyContent extends DTO
{
    public AppleMfbOutboundMessageContentType $type;

    #[Items(min: 2, max: 5)]
    public AppleMfbOutboundQuickReplyContentItems $items;

    #[Pattern('^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$')]
    public string $requestIdentifier;

    #[Length(min: 0, max: 200)]
    public string $summaryText;
}
