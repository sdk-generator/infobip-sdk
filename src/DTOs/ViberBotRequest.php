<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ViberBotMessageArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ViberBotRequest extends DTO
{
    #[Required]
    public ViberBotMessageArray $messages;

    public ViberBotMessageRequestOptions $options;
}
