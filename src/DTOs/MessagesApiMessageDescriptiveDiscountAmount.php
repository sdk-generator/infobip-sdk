<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageDescriptiveDiscountAmount extends DTO
{
    public string $description;

    #[Range(min: 0)]
    public float $value;
}
