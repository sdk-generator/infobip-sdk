<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsSenderUpdateEventArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsSenderUpdateWebhookResponse extends DTO
{
    #[Required]
    public RcsSenderUpdateEventArray $results;
}
