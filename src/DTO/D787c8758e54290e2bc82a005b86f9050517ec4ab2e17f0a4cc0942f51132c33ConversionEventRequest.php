<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\D787c8758e54290e2bc82a005b86f9050517ec4ab2e17f0a4cc0942f51132c33ConversionEventRequestConversions;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class D787c8758e54290e2bc82a005b86f9050517ec4ab2e17f0a4cc0942f51132c33ConversionEventRequest extends DTO
{
    #[Required, Items(min: 1, max: 1000)]
    public D787c8758e54290e2bc82a005b86f9050517ec4ab2e17f0a4cc0942f51132c33ConversionEventRequestConversions $conversions;

    public string $sourceId;
}
