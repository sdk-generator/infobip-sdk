<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LinkedConversationArray;
use \SDKRuntime\Models\DTO;

final class LinkedConversations extends DTO
{
    public LinkedConversationArray $linkedConversations;
}
