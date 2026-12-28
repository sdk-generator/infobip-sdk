<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveOrderUPIIntentPaymentDetails extends DTO
{
    #[Required]
    public string $type;

    public Beneficiary $beneficiary;

    #[Discriminator('type', ['LINK' => UPIIntentPaymentLinkFormat::class]), Required]
    public UPIIntentPaymentLinkFormat $format;

    #[Required, Pattern('[A-Za-z0-9\\-_.]{1,35}'), Length(min: 1)]
    public string $id;
}
