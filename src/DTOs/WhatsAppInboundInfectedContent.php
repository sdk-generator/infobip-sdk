<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\WhatsAppInboundAudioContent\Context;
use \InfobipSDK\DTOs\WhatsAppInboundContactsContent\Referral;
use \InfobipSDK\Enums\WhatsAppInboundContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundInfectedContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    public Context $context;

    public string $malware;

    public Referral $referral;
}
