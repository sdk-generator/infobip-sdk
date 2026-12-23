<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SendResponse2Messages;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SendResponse2 extends DTO
{
    #[Required]
    public string $bulkId;

    #[Required]
    public SendResponse2Messages $messages;
}
