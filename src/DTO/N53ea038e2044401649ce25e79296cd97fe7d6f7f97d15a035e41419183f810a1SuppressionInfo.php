<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1SuppressionInfo extends DTO
{
    #[Required]
    public string $createdDate;

    #[Required]
    public string $domainName;

    #[Required]
    public string $emailAddress;

    #[Required]
    public string $reason;

    #[Required]
    public string $type;
}
