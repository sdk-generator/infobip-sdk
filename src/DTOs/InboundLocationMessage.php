<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post\{Context, Identity, Referral};
use \InfobipSDK\Enums\Webhooks\ReceiveOmniFailoverInboundMessages\Post\InboundMessage\Type;
use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class InboundLocationMessage extends DTO
{
    public Context $context;

    public Identity $identity;

    public Referral $referral;

    public Type $type;

    #[RequestOnly]
    public string $address;

    #[RequestOnly, Required]
    public float $latitude;

    #[RequestOnly, Required]
    public float $longitude;

    #[RequestOnly]
    public string $name;

    #[RequestOnly]
    public string $url;
}
