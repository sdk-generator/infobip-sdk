<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Whatsapp\Resource1\Message\Template\Post;

use \InfobipSDK\Collections\Whatsapp\Resource1\Message\Audio\Post\SingleMessageInfoArray;
use \SDKRuntime\Models\DTO;

final class BulkMessageInfo extends DTO
{
    public string $bulkId;

    public SingleMessageInfoArray $messages;
}
