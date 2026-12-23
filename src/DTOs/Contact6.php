<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{Contact6Addresses, Contact6Emails, Contact6Phones, Contact6Urls};
use \SDKRuntime\Attributes\{Pattern, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class Contact6 extends DTO
{
    #[RequestOnly]
    public Contact6Addresses $addresses;

    #[RequestOnly, Pattern('([12]\\d{3}-(0[1-9]|1[0-2])-(0[1-9]|[12]\\d|3[01]))')]
    public string $birthday;

    #[RequestOnly]
    public Contact6Emails $emails;

    #[RequestOnly, Required]
    public Name2 $name;

    #[RequestOnly]
    public Organization2 $org;

    #[RequestOnly]
    public Contact6Phones $phones;

    #[RequestOnly]
    public Contact6Urls $urls;
}
