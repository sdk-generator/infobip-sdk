<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Viber\Resource1\Message\Text\Post;

use \InfobipSDK\Collections\Viber\Resource1\Message\File\Post\SingleMessageInfoArray;
use \SDKRuntime\Models\DTO;

final class BulkMessageInfo extends DTO
{
    public string $bulkId;

    public SingleMessageInfoArray $messages;
}
