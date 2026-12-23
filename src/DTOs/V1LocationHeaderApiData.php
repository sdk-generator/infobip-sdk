<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\V1LocationHeaderApiDataFormat;
use \SDKRuntime\Models\DTO;

final class V1LocationHeaderApiData extends DTO
{
    public V1LocationHeaderApiDataFormat $format;
}
