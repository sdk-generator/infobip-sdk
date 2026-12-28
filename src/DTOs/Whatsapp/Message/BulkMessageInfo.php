<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Whatsapp\Message;

use \InfobipSDK\Collections\Whatsapp\Message\SingleMessageInfoArray;
use \SDKRuntime\Models\DTO;

final class BulkMessageInfo extends DTO
{
    public string $bulkId;

    public SingleMessageInfoArray $messages;
}
