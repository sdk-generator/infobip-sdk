<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BrandPreview extends DTO
{
    public string $brandId;

    public string $brandName;

    public string $website;
}
