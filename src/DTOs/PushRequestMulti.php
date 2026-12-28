<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PushRequestArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PushRequestMulti extends DTO
{
    #[Required, Length(min: 1)]
    public PushRequestArray $messages;
}
