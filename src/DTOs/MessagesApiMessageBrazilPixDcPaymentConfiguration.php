<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{MessagesApiMessageBrazilPixDcPaymentContentKeyType, MessagesApiMessagePaymentConfigurationType};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageBrazilPixDcPaymentConfiguration extends DTO
{
    #[Required]
    public MessagesApiMessagePaymentConfigurationType $type;

    public string $code;

    public string $id;

    public string $key;

    public MessagesApiMessageBrazilPixDcPaymentContentKeyType $keyType;

    public string $merchantName;

    #[Length(min: 1, max: 60)]
    public string $name;
}
