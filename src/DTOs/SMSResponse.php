<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SMSResponseMessages;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class SMSResponse extends DTO
{
    #[ResponseOnly]
    public string $bulkId;

    #[ResponseOnly]
    public SMSResponseMessages $messages;
}
