<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MultiTtsApiRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class MultiTtsApiRequest extends DTO
{
    #[Required, Items(min: 1)]
    public MultiTtsApiRequestMessages $messages;
}
