<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Status2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Eb583710b0e1739c1b6da279daf56e71bef92e0a50c90d88ff2c7fea69527204VerificationWebhookRequest extends DTO
{
    #[Required]
    public Eb583710b0e1739c1b6da279daf56e71bef92e0a50c90d88ff2c7fea69527204VerificationWebhookData $data;

    #[Required]
    public string $partnerReference;

    #[Required]
    public string $sessionId;

    public Status2 $status;
}
