<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ApiBulkRequestDestinations;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class ApiBulkRequest extends DTO
{
    #[Required, Items(min: 1, max: 100000)]
    public ApiBulkRequestDestinations $destinations;

    #[Length(min: 0, max: 200)]
    public string $validationRequestId;
}
