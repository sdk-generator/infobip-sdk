<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SendResultMessages;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SendResult extends DTO
{
    public string $bulkId;

    public string $errorMessage;

    #[Required]
    public SendResultMessages $messages;
}
