<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ViberBotRequestMessages;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ViberBotRequest extends DTO
{
    #[Required]
    public ViberBotRequestMessages $messages;

    public ViberBotMessageRequestOptions $options;
}
