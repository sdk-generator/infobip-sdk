<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SendResponseMessages;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SendResponse extends DTO
{
    public string $bulkId;

    #[Required]
    public SendResponseMessages $messages;
}
