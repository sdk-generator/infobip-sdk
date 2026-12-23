<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DialToConversationsData extends DTO
{
    #[Required]
    public DialToConversationsOptions $options;
}
