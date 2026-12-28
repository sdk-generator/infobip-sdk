<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ResultArray;
use \SDKRuntime\Models\DTO;

final class WebhookDLRPayload extends DTO
{
    public ResultArray $results;
}
