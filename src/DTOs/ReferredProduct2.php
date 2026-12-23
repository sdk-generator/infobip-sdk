<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ReferredProduct2 extends DTO
{
    #[Required, Length(min: 1)]
    public string $catalogId;

    #[Required, Length(min: 1)]
    public string $productRetailerId;
}
