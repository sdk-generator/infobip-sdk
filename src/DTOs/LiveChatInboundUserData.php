<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LiveChatInboundUserData extends DTO
{
    #[Required]
    public int $cdpPersonId;

    public LiveChatInboundUserIdentity $userIdentity;
}
