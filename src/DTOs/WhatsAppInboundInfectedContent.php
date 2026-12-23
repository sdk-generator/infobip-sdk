<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WhatsAppInboundContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundInfectedContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    public Context4 $context;

    public string $malware;

    public Referral2 $referral;
}
