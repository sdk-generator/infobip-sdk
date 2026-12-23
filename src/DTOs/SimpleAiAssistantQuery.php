<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SimpleAiAssistantQuery extends DTO
{
    #[Required]
    public string $message;

    public bool $returnContexts;

    public string $sessionId;

    public bool $useSharedHistory;
}
