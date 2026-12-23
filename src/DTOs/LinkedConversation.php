<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LinkedConversation extends DTO
{
    #[Required]
    public LinkedConversationMember $childConversation;

    #[Required]
    public LinkedConversationMember $parentConversation;
}
