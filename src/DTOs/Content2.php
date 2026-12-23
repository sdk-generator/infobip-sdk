<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Content2 extends DTO
{
    public string $retentionUntil;

    #[Required]
    public string $url;
}
