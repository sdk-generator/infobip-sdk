<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TemplateLang;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TemplateBody extends DTO
{
    #[Required]
    public TemplateLang $language;

    #[Required, Length(min: 1, max: 1000)]
    public string $template;
}
