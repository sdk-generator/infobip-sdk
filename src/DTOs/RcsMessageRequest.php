<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsMessageRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class RcsMessageRequest extends DTO
{
    #[Required, Items(min: 1)]
    public RcsMessageRequestMessages $messages;

    public RcsMessageRequestOptions $options;
}
