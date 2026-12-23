<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{InboundContactAddresses, InboundContactEmails, InboundContactPhones, InboundContactUrls};
use \SDKRuntime\Models\DTO;

final class InboundContact extends DTO
{
    public InboundContactAddresses $addresses;

    public string $birthday;

    public InboundContactEmails $emails;

    public InboundName $name;

    public Organization3 $org;

    public InboundContactPhones $phones;

    public InboundContactUrls $urls;
}
