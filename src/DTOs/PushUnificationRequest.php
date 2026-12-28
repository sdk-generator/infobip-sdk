<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PushUnificationMessageArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PushUnificationRequest extends DTO
{
    #[Required, Length(min: 1)]
    public PushUnificationMessageArray $messages;

    public PushMessageRequestOptions $options;
}
