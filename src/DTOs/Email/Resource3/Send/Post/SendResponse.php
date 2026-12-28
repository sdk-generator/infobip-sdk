<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Email\Resource3\Send\Post;

use \InfobipSDK\Collections\Email\Resource3\Send\Post\ResponseDetailsArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SendResponse extends DTO
{
    public string $bulkId;

    #[Required]
    public ResponseDetailsArray $messages;
}
