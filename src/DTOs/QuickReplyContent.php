<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post\{Context, Identity, Referral};
use \InfobipSDK\Enums\Webhooks\ReceiveOmniFailoverInboundMessages\Post\InboundMessage\Type;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class QuickReplyContent extends DTO
{
    public Context $context;

    public Identity $identity;

    public Referral $referral;

    public Type $type;

    #[Required, Length(min: 0, max: 128)]
    public string $payload;

    #[Required, Length(min: 0, max: 20)]
    public string $text;
}
