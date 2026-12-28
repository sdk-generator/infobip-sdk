<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\PushUserPersonalizationRequest\Attributes;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PushUserPersonalizationRequest extends DTO
{
    public Attributes $attributes;

    #[Required]
    public PushUserIdentity $identity;
}
