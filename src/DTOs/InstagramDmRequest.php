<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InstagramDmMessageArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InstagramDmRequest extends DTO
{
    #[Required]
    public InstagramDmMessageArray $messages;

    public InstagramDmMessageRequestOptions $options;
}
