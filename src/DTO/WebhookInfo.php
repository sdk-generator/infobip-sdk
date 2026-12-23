<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type11;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WebhookInfo extends DTO
{
    public Type11 $type;

    #[Required]
    public string $url;
}
