<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WebhookStatusNotifApiDocRequestBodyResults;
use \SDKRuntime\Models\DTO;

final class WebhookStatusNotifApiDocRequestBody extends DTO
{
    public WebhookStatusNotifApiDocRequestBodyResults $results;
}
