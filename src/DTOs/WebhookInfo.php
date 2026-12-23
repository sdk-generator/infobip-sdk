<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WebhookInfoType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WebhookInfo extends DTO
{
    public WebhookInfoType $type;

    #[Required]
    public string $url;
}
