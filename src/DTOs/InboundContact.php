<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{InboundAddressArray, InboundPhoneArray};
use \InfobipSDK\Collections\Webhooks\ReceiveInboundWhatsappMessages\Post\{EmailArray, UrlArray};
use \InfobipSDK\DTOs\Webhooks\ReceiveInboundWhatsappMessages\Post\Organization;
use \SDKRuntime\Models\DTO;

final class InboundContact extends DTO
{
    public InboundAddressArray $addresses;

    public string $birthday;

    public EmailArray $emails;

    public InboundName $name;

    public Organization $org;

    public InboundPhoneArray $phones;

    public UrlArray $urls;
}
