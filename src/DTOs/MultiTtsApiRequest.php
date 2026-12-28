<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MultiTtsApiMessageArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MultiTtsApiRequest extends DTO
{
    #[Required, Length(min: 1)]
    public MultiTtsApiMessageArray $messages;
}
