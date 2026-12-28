<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FlowDataResponseArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetSenderFlowsResponse extends DTO
{
    #[Required]
    public FlowDataResponseArray $flows;
}
