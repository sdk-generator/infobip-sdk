<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class TemplateContent extends DTO
{
    #[Required, Length(min: 1)]
    public string $language;

    #[Required]
    public TemplateDataContent $templateData;

    #[Required, Pattern('[a-z0-9_]+$'), Length(min: 1, max: 512)]
    public string $templateName;
}
