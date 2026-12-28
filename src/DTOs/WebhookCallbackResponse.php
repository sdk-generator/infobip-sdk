<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CmlScript;
use \SDKRuntime\Models\DTO;

final class WebhookCallbackResponse extends DTO
{
    public CmlScript $actions;
}
