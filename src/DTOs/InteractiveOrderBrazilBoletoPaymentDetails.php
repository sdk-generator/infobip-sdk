<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveOrderBrazilBoletoPaymentDetails extends DTO
{
    #[Required]
    public string $type;

    #[Length(min: 1)]
    public string $code;

    #[Pattern('[A-Za-z0-9\\-_.]{1,35}'), Length(min: 1)]
    public string $id;
}
