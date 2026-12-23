<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ProviderUpdateWebhookResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProviderUpdateWebhookResponse extends DTO
{
    #[Required]
    public ProviderUpdateWebhookResponseResults $results;
}
