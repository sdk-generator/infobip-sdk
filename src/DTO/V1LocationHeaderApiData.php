<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MessagesApiTemplateHeaderType;
use \SDKRuntime\Models\DTO;

final class V1LocationHeaderApiData extends DTO
{
    public MessagesApiTemplateHeaderType $format;
}
