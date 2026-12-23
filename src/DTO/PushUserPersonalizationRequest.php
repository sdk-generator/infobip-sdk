<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PushUserPersonalizationRequest extends DTO
{
    public PushUserPersonalizationRequestAttributes $attributes;

    #[Required]
    public PushUserIdentity $identity;
}
