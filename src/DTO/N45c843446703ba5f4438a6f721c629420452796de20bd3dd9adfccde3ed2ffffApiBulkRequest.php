<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffApiBulkRequestDestinations;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffApiBulkRequest extends DTO
{
    #[Required, Items(min: 1, max: 100000)]
    public N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffApiBulkRequestDestinations $destinations;

    #[Length(min: 0, max: 200)]
    public string $validationRequestId;
}
