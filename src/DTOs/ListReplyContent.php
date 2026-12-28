<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post\{Context, Identity, Referral};
use \InfobipSDK\Enums\Webhooks\ReceiveOmniFailoverInboundMessages\Post\InboundMessage\Type;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ListReplyContent extends DTO
{
    public Context $context;

    public Identity $identity;

    public Referral $referral;

    public Type $type;

    #[Length(min: 0, max: 72)]
    public string $description;

    #[Required, Length(min: 0, max: 200)]
    public string $id;

    #[Required, Length(min: 0, max: 24)]
    public string $title;
}
