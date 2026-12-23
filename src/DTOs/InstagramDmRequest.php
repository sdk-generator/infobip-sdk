<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InstagramDmRequestMessages;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InstagramDmRequest extends DTO
{
    #[Required]
    public InstagramDmRequestMessages $messages;

    public InstagramDmMessageRequestOptions $options;
}
