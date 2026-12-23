<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\F92ed732784664dca5efb3669b03438e69cca5f33f4420f5b4996e58aa137657RequestStatusResponseDetails;
use \InfobipSDK\Enums\F92ed732784664dca5efb3669b03438e69cca5f33f4420f5b4996e58aa137657StatusResponse;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class F92ed732784664dca5efb3669b03438e69cca5f33f4420f5b4996e58aa137657RequestStatusResponse extends DTO
{
    public F92ed732784664dca5efb3669b03438e69cca5f33f4420f5b4996e58aa137657RequestStatusResponseDetails $details;

    #[Required]
    public string $requestId;

    #[Required]
    public F92ed732784664dca5efb3669b03438e69cca5f33f4420f5b4996e58aa137657StatusResponse $status;
}
