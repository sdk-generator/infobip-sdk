<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\ApplicationsResponseApplications;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApplicationsResponse extends DTO
{
    #[Required]
    public ApplicationsResponseApplications $applications;
}
