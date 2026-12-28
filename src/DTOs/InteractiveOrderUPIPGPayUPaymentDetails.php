<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveOrderUPIPGPayUPaymentDetails extends DTO
{
    #[Required]
    public string $type;

    public Beneficiary $beneficiary;

    #[Length(min: 0, max: 4)]
    public Strings $callbackData;

    #[Required, Pattern('[A-Za-z0-9\\-_.]{1,35}'), Length(min: 1)]
    public string $id;
}
