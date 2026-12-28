<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Omni\Resource1\Advanced\Post;

use \InfobipSDK\Collections\Omni\Resource1\Advanced\Post\{AddressArray, EmailArray, PhoneArray, UrlArray};
use \SDKRuntime\Attributes\{Pattern, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class Contact extends DTO
{
    #[RequestOnly]
    public AddressArray $addresses;

    #[RequestOnly, Pattern('([12]\\d{3}-(0[1-9]|1[0-2])-(0[1-9]|[12]\\d|3[01]))')]
    public string $birthday;

    #[RequestOnly]
    public EmailArray $emails;

    #[RequestOnly, Required]
    public Name $name;

    #[RequestOnly]
    public Organization $org;

    #[RequestOnly]
    public PhoneArray $phones;

    #[RequestOnly]
    public UrlArray $urls;
}
