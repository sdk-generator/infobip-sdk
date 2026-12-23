<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8PushUserPersonalizationRequest extends DTO
{
    public N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8PushUserPersonalizationRequestAttributes $attributes;

    #[Required]
    public N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8PushUserIdentity $identity;
}
