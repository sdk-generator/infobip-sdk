<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\ConversationResultPageConversations;
use \SDKRuntime\Models\DTO;

final class ConversationResultPage extends DTO
{
    public ConversationResultPageConversations $conversations;

    public Pagination $pagination;
}
