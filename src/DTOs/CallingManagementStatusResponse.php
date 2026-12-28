<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CallingManagementStatusResponse extends DTO
{
    #[Required]
    public bool $callingAllowed;

    #[Required]
    public CallingSettings $callingSettings;
}
