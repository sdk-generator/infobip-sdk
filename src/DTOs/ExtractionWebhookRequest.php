<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ExtractionWebhookRequestStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ExtractionWebhookRequest extends DTO
{
    #[Required]
    public ExtractionWebhookData $data;

    #[Required]
    public string $partnerReference;

    #[Required]
    public string $sessionId;

    public ExtractionWebhookRequestStatus $status;
}
