<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Email\Resource1\Logs\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Content extends DTO
{
    public string $retentionUntil;

    #[Required]
    public string $url;
}
