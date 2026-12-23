<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AddFlowJsonResponseValidationErrors;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AddFlowJsonResponse extends DTO
{
    #[Required]
    public AddFlowJsonResponseValidationErrors $validationErrors;
}
