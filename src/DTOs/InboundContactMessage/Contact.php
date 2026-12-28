<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\InboundContactMessage;

use \InfobipSDK\Collections\InboundContactMessage\{AddressArray, EmailArray, PhoneArray, UrlArray};
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Contact extends DTO
{
    public AddressArray $addresses;

    #[RequestOnly]
    public string $birthday;

    public EmailArray $emails;

    public Name $name;

    public Organization $org;

    public PhoneArray $phones;

    public UrlArray $urls;
}
