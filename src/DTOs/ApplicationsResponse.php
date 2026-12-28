<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ApplicationsResponse\ApplicationResponseArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApplicationsResponse extends DTO
{
    #[Required]
    public ApplicationResponseArray $applications;
}
