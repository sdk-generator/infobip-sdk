<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PushUnificationRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class PushUnificationRequest extends DTO
{
    #[Required, Items(min: 1)]
    public PushUnificationRequestMessages $messages;

    public PushMessageRequestOptions $options;
}
