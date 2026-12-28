<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ConversationApiModelArray;
use \SDKRuntime\Models\DTO;

final class ConversationResultPage extends DTO
{
    public ConversationApiModelArray $conversations;

    public Pagination $pagination;
}
