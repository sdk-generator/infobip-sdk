<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BulkMessageMessages;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class BulkMessage extends DTO
{
    #[Length(min: 0, max: 100)]
    public string $bulkId;

    #[Required, Items(min: 1)]
    public BulkMessageMessages $messages;
}
