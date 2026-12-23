<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SuppressionInfo extends DTO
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
