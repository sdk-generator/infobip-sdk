<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{PixFlowType, PixKeyType};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveOrderBrazilPixDcPaymentDetails extends DTO
{
    #[Required]
    public string $type;

    #[Length(min: 1)]
    public string $code;

    public PixFlowType $flowType;

    #[Pattern('[A-Za-z0-9\\-_.]{1,35}')]
    public string $id;

    #[Length(min: 1)]
    public string $key;

    public PixKeyType $keyType;

    #[Length(min: 1)]
    public string $merchantName;
}
