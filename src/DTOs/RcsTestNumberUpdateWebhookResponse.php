<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsTestNumberUpdateWebhookResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsTestNumberUpdateWebhookResponse extends DTO
{
    #[Required]
    public RcsTestNumberUpdateWebhookResponseResults $results;
}
