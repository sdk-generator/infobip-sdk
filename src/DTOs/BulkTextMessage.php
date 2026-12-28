<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ViberTextMessageArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class BulkTextMessage extends DTO
{
    #[Length(min: 0, max: 100)]
    public string $bulkId;

    #[Required, Length(min: 1)]
    public ViberTextMessageArray $messages;
}
