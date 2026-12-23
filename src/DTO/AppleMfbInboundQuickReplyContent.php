<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\AppleMfbInboundMessageContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundQuickReplyContent extends DTO
{
    public AppleMfbInboundMessageContentType $type;

    public Context2 $context;

    public QuickReplySelectedItem $quickReplySelectedItem;

    #[Length(min: 1)]
    public string $requestIdentifier;
}
