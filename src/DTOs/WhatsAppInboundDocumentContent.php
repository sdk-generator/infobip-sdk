<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\WhatsAppInboundAudioContent\Context;
use \InfobipSDK\DTOs\WhatsAppInboundContactsContent\Referral;
use \InfobipSDK\Enums\WhatsAppInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundDocumentContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    public string $caption;

    public Context $context;

    public Referral $referral;

    #[Required, Length(min: 1)]
    public string $url;
}
