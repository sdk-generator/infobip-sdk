<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveOrderUPILinkPaymentDetails extends DTO
{
    #[Required]
    public string $type;

    public Beneficiary $beneficiary;

    #[Pattern('[A-Za-z0-9\\-_.]{1,35}'), Length(min: 1)]
    public string $id;

    #[Length(min: 1)]
    public string $paymentLink;
}
