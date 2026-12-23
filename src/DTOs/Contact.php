<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{ContactAddresses, ContactEmails, ContactPhones, ContactUrls};
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Contact extends DTO
{
    public ContactAddresses $addresses;

    #[RequestOnly]
    public string $birthday;

    public ContactEmails $emails;

    public Name $name;

    public Organization $org;

    public ContactPhones $phones;

    public ContactUrls $urls;
}
