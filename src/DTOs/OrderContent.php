<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Webhooks\ReceiveOmniFailoverInboundMessages\Post\ProductItemArray;
use \InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post\{Context, Identity, Referral};
use \InfobipSDK\Enums\Webhooks\ReceiveOmniFailoverInboundMessages\Post\InboundMessage\Type;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class OrderContent extends DTO
{
    public Context $context;

    public Identity $identity;

    public Referral $referral;

    public Type $type;

    #[Required, Length(min: 0)]
    public string $catalogId;

    #[Required, Length(min: 1)]
    public ProductItemArray $productItems;

    public string $text;
}
