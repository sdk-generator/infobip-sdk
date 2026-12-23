<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FacebookInboundContentType;
use \SDKRuntime\Models\DTO;

final class FacebookInboundTextContent extends DTO
{
    public FacebookInboundContentType $type;

    public string $mid;

    public FacebookMoQuickReply $quickReply;

    public ReplyTo $replyTo;

    public string $text;
}
