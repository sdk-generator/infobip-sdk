<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InteractiveLocationRequestContent extends DTO
{
    #[Required]
    public InteractiveBodyContent $body;
}
