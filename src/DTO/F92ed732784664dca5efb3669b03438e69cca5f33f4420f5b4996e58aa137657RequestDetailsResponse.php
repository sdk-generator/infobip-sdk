<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\F92ed732784664dca5efb3669b03438e69cca5f33f4420f5b4996e58aa137657StatusResponse;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class F92ed732784664dca5efb3669b03438e69cca5f33f4420f5b4996e58aa137657RequestDetailsResponse extends DTO
{
    #[Required]
    public string $account;

    #[Format('int32')]
    public int $errorCode;

    public string $errorMessage;

    #[Required]
    public F92ed732784664dca5efb3669b03438e69cca5f33f4420f5b4996e58aa137657StatusResponse $status;
}
