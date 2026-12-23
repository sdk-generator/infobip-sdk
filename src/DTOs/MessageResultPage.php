<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessageResultPageMessages;
use \SDKRuntime\Models\DTO;

final class MessageResultPage extends DTO
{
    public MessageResultPageMessages $messages;

    public Pagination $pagination;
}
