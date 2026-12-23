<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WhatsAppInboundContactsContentContacts;
use \InfobipSDK\Enums\WhatsAppInboundContentType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundContactsContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    #[Items(min: 1)]
    public WhatsAppInboundContactsContentContacts $contacts;

    public Context4 $context;

    public Referral2 $referral;
}
