<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class AttributesRequestDto extends DTO
{
    public DeviceLocationRequestDto $deviceLocation;

    public NationalIdentityNumberDto $nationalIdentityNumber;

    public SimSwapRequestDto $simSwap;
}
