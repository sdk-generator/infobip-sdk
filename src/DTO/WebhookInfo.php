<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type15;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WebhookInfo extends DTO
{
    public Type15 $type;

    #[Required]
    public string $url;
}
