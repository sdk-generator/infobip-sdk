<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{ContactContentAddresses, ContactContentEmails, ContactContentPhones, ContactContentUrls};
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ContactContent extends DTO
{
    public ContactContentAddresses $addresses;

    #[Pattern('([12]\\d{3}-(0[1-9]|1[0-2])-(0[1-9]|[12]\\d|3[01]))')]
    public string $birthday;

    public ContactContentEmails $emails;

    #[Required]
    public NameContent $name;

    public OrganizationContent $org;

    public ContactContentPhones $phones;

    public ContactContentUrls $urls;
}
