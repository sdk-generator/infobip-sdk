<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\WhatsAppInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundDocumentContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    public string $caption;

    public Context4 $context;

    public Referral2 $referral;

    #[Length(min: 1)]
    public string $url;
}
