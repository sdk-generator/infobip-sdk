<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Omni\Resource1\Advanced\Post;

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
    public string $type;

    #[RequestOnly]
    public string $zip;
}
