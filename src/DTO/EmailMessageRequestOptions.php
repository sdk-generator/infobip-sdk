<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\ClientPriority;
use \SDKRuntime\Models\DTO;

final class EmailMessageRequestOptions extends DTO
{
    public ClientPriority $clientPriority;

    public EmailRequestSchedulingSettings $schedule;

    public EmailUrlOptions $tracking;
}
