<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488TemplateLang;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488TemplateBody extends DTO
{
    #[Required]
    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488TemplateLang $language;

    #[Required, Length(min: 1, max: 1000)]
    public string $template;
}
