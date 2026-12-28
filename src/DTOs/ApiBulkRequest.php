<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ValidationDestinationArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ApiBulkRequest extends DTO
{
    #[Required, Length(min: 1, max: 100000)]
    public ValidationDestinationArray $destinations;

    #[Length(min: 0, max: 200)]
    public string $validationRequestId;
}
