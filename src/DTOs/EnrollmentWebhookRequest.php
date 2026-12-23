<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Status8;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EnrollmentWebhookRequest extends DTO
{
    #[Required]
    public EnrollmentWebhookData $data;

    #[Required]
    public string $partnerReference;

    #[Required]
    public string $sessionId;

    public Status8 $status;
}
