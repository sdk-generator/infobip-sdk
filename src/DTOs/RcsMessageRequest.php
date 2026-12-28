<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsMessageArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsMessageRequest extends DTO
{
    #[Required, Length(min: 1)]
    public RcsMessageArray $messages;

    public RcsMessageRequestOptions $options;
}
