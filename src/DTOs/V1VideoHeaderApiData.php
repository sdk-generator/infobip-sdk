<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\V1VideoHeaderApiDataFormat;
use \SDKRuntime\Models\DTO;

final class V1VideoHeaderApiData extends DTO
{
    public V1VideoHeaderApiDataFormat $format;
}
