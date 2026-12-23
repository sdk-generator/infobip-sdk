<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\ConversationPriority;
use \SDKRuntime\Models\DTO;

final class ConversationRoutingResultApiResponse extends DTO
{
    public string $id;

    public ConversationPriority $priority;

    public string $queueId;
}
