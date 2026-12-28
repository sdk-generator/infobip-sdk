<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EmailResponse\MessageResponseMessageResponseDetailsArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class EmailResponse extends DTO
{
    public string $bulkId;

    #[Required, Length(min: 1)]
    public MessageResponseMessageResponseDetailsArray $messages;
}
