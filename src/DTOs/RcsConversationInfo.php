<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsConversationInfo extends DTO
{
    #[Required]
    public bool $canInitiate;

    public string $id;
}
