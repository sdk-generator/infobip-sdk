<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsSenderLaunchStatusEventArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsSenderLaunchStatusWebhookResponse extends DTO
{
    #[Required]
    public RcsSenderLaunchStatusEventArray $results;
}
