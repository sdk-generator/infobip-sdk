<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InteractiveOrderUPIIntentPaymentDetails extends DTO
{
    #[Required]
    public string $type;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2Beneficiary $beneficiary;

    #[Discriminator('type', ['LINK' => F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2UPIIntentPaymentLinkFormat::class])]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2UPIIntentPaymentLinkFormat $format;

    #[Pattern('[A-Za-z0-9\\-_.]{1,35}'), Length(min: 1)]
    public string $id;
}
