<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsSenderUpdateWebhookResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsSenderUpdateWebhookResponse extends DTO
{
    #[Required]
    public RcsSenderUpdateWebhookResponseResults $results;
}
