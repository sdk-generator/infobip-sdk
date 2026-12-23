<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\CmlScript;
use \SDKRuntime\Models\DTO;

final class WebhookCallbackResponse extends DTO
{
    public CmlScript $actions;
}
