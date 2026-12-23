<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \InfobipSDK\Enums\InstagramDmInboundContentType;
use \SDKRuntime\Models\DTO;

final class InstagramDmInboundTextContent extends DTO
{
    public InstagramDmInboundContentType $type;

    public string $mid;

    public InstagramDmInboundQuickReply $quickReply;

    public ReferralInstagramDmInboundContent $referral;

    public stdClass $replyTo;

    public string $text;
}
