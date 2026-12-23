<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PayloadOperator;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PayloadConditionDto extends DTO
{
    #[Required]
    public string $attribute;

    #[Required]
    public PayloadOperator $operator;

    #[Required]
    public string $value;
}
