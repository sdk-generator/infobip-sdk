<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{AddressContentArray, EmailContentArray, PhoneContentArray, UrlContentArray};
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ContactContent extends DTO
{
    public AddressContentArray $addresses;

    #[Pattern('([12]\\d{3}-(0[1-9]|1[0-2])-(0[1-9]|[12]\\d|3[01]))')]
    public string $birthday;

    public EmailContentArray $emails;

    #[Required]
    public NameContent $name;

    public OrganizationContent $org;

    public PhoneContentArray $phones;

    public UrlContentArray $urls;
}
