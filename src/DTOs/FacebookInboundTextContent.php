<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FacebookInboundContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FacebookInboundTextContent extends DTO
{
    public FacebookInboundContentType $type;

    public string $mid;

    #[Required]
    public FacebookMoQuickReply $quickReply;

    #[Required]
    public ReplyTo $replyTo;

    public string $text;
}
