<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{WhatsAppSenderLimit, WhatsAppSenderQualityRating, WhatsAppSenderStatus};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WhatsAppSenderQuality extends DTO
{
    #[Required]
    public WhatsAppSenderLimit $currentLimit;

    public string $lastUpdated;

    #[Required]
    public WhatsAppSenderQualityRating $qualityRating;

    #[Required]
    public string $sender;

    #[Required]
    public WhatsAppSenderStatus $status;
}
