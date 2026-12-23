<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\KycWebhookRequestStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class KycWebhookRequest extends DTO
{
    #[Required]
    public KycWebhookData $data;

    #[Required]
    public string $partnerReference;

    #[Required]
    public string $sessionId;

    public KycWebhookRequestStatus $status;
}
