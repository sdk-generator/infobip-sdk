<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FlowPersonRequestFlowVariables;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FlowPersonRequest extends DTO
{
    public FlowPersonRequestFlowVariables $flowVariables;

    #[Required]
    public IamPersonV2 $personData;
}
