<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\V1DocumentHeaderApiDataFormat;
use \SDKRuntime\Models\DTO;

final class V1DocumentHeaderApiData extends DTO
{
    public V1DocumentHeaderApiDataFormat $format;
}
