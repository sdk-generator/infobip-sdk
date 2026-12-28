<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TemplateRcsApiMtContent extends DTO
{
    public StringMap $templateData;

    #[Required, Length(min: 1)]
    public string $templateName;
}
