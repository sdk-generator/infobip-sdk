<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AdvancedTtsApiMessageArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AdvancedTtsApiRequest extends DTO
{
    public string $bulkId;

    #[Required, Length(min: 1)]
    public AdvancedTtsApiMessageArray $messages;
}
