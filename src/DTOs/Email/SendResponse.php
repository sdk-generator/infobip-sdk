<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Email;

use \InfobipSDK\Collections\SendResponse\ResponseDetailsArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SendResponse extends DTO
{
    public string $bulkId;

    #[Required]
    public ResponseDetailsArray $messages;
}
