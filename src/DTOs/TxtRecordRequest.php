<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TxtRecordRequest extends DTO
{
    #[Required]
    public string $fqdn;

    #[Required]
    public string $value;
}
