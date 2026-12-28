<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post;

use \InfobipSDK\Enums\AddressType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Address extends DTO
{
    #[RequestOnly]
    public string $city;

    #[RequestOnly]
    public string $country;

    #[RequestOnly]
    public string $countryCode;

    #[RequestOnly]
    public string $state;

    #[RequestOnly]
    public string $street;

    #[RequestOnly]
    public AddressType $type;

    #[RequestOnly]
    public string $zip;
}
