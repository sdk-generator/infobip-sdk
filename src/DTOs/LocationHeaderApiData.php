<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LocationHeaderApiDataFormat;
use \SDKRuntime\Models\DTO;

final class LocationHeaderApiData extends DTO
{
    public LocationHeaderApiDataFormat $format;
}
