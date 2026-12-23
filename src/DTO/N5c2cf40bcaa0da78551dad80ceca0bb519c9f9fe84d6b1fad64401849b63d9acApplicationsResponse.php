<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N5c2cf40bcaa0da78551dad80ceca0bb519c9f9fe84d6b1fad64401849b63d9acApplicationsResponseApplications;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N5c2cf40bcaa0da78551dad80ceca0bb519c9f9fe84d6b1fad64401849b63d9acApplicationsResponse extends DTO
{
    #[Required]
    public N5c2cf40bcaa0da78551dad80ceca0bb519c9f9fe84d6b1fad64401849b63d9acApplicationsResponseApplications $applications;
}
