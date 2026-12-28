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

    #[Required, Length(min: 1)]
    public string $code;

    public PixFlowType $flowType;

    #[Required, Pattern('[A-Za-z0-9\\-_.]{1,35}')]
    public string $id;

    #[Required, Length(min: 1)]
    public string $key;

    #[Required]
    public PixKeyType $keyType;

    #[Required, Length(min: 1)]
    public string $merchantName;
}
