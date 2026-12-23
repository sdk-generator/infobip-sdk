<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{ApiRisk, WhatsAppSenderLimit, WhatsAppSenderStatus};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WhatsAppSenderQuality extends DTO
{
    #[Required]
    public WhatsAppSenderLimit $currentLimit;

    public string $lastUpdated;

    #[Required]
    public ApiRisk $qualityRating;

    #[Required]
    public string $sender;

    #[Required]
    public WhatsAppSenderStatus $status;
}
