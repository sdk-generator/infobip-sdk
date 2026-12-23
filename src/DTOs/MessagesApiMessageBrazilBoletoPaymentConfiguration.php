<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMessagePaymentConfigurationType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageBrazilBoletoPaymentConfiguration extends DTO
{
    #[Required]
    public MessagesApiMessagePaymentConfigurationType $type;

    public string $code;

    public string $id;
}
