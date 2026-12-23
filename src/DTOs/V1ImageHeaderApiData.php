<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\V1ImageHeaderApiDataFormat;
use \SDKRuntime\Models\DTO;

final class V1ImageHeaderApiData extends DTO
{
    public V1ImageHeaderApiDataFormat $format;
}
