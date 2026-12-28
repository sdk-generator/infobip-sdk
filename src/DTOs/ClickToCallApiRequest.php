<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ClickToCallApiMessageArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ClickToCallApiRequest extends DTO
{
    public string $bulkId;

    #[Required, Length(min: 1)]
    public ClickToCallApiMessageArray $messages;
}
