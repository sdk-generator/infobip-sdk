<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WebhookPersonUniqueFieldType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WebhookPersonUniqueField extends DTO
{
    #[Required]
    public string $identifier;

    public string $sender;

    #[Required]
    public WebhookPersonUniqueFieldType $type;
}
