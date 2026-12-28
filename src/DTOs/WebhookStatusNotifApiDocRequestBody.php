<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WebhookStatusNotifApiDocResultArray;
use \SDKRuntime\Models\DTO;

final class WebhookStatusNotifApiDocRequestBody extends DTO
{
    public WebhookStatusNotifApiDocResultArray $results;
}
