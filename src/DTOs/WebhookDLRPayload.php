<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WebhookDLRPayloadResults;
use \SDKRuntime\Models\DTO;

final class WebhookDLRPayload extends DTO
{
    public WebhookDLRPayloadResults $results;
}
