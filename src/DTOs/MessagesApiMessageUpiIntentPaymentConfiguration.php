<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMessagePaymentConfigurationType;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageUpiIntentPaymentConfiguration extends DTO
{
    #[Required]
    public MessagesApiMessagePaymentConfigurationType $type;

    public MessagesApiMessagePaymentBeneficiary $beneficiary;

    #[Discriminator('type', ['LINK' => MessagesApiUpiIntentPaymentLinkFormat::class])]
    public MessagesApiUpiIntentPaymentLinkFormat $format;

    public string $id;
}
