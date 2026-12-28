<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\EmailLog;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Content extends DTO
{
    public string $retentionUntil;

    #[Required]
    public string $url;
}
