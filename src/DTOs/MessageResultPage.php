<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessageApiResponseArray;
use \SDKRuntime\Models\DTO;

final class MessageResultPage extends DTO
{
    public MessageApiResponseArray $messages;

    public Pagination $pagination;
}
