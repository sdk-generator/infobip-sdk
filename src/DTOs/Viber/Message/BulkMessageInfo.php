<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Viber\Message;

use \InfobipSDK\Collections\Viber\Message\SingleMessageInfoArray;
use \SDKRuntime\Models\DTO;

final class BulkMessageInfo extends DTO
{
    public string $bulkId;

    public SingleMessageInfoArray $messages;
}
