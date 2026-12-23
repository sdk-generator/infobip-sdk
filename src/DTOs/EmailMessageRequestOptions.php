<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ClientPriority;
use \SDKRuntime\Models\DTO;

final class EmailMessageRequestOptions extends DTO
{
    public ClientPriority $clientPriority;

    public EmailRequestSchedulingSettings $schedule;

    public EmailUrlOptions $tracking;
}
