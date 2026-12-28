<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageShipping extends DTO
{
    #[Required, Range(min: 0)]
    public float $amount;

    public string $description;

    public string $identifier;

    public string $label;
}
