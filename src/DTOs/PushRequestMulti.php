<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PushRequestMultiMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class PushRequestMulti extends DTO
{
    #[Required, Items(min: 1)]
    public PushRequestMultiMessages $messages;
}
