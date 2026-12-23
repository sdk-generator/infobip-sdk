<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Type16;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundQuickReplyContent extends DTO
{
    public Type16 $type;

    public Context2 $context;

    public QuickReplySelectedItem $quickReplySelectedItem;

    #[Length(min: 1)]
    public string $requestIdentifier;
}
