<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InboundContactArray;
use \InfobipSDK\DTOs\WhatsAppInboundAudioContent\Context;
use \InfobipSDK\DTOs\WhatsAppInboundContactsContent\Referral;
use \InfobipSDK\Enums\WhatsAppInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundContactsContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    #[Required, Length(min: 1)]
    public InboundContactArray $contacts;

    public Context $context;

    public Referral $referral;
}
