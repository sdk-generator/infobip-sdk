<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Viber\Resource1\Senders\BySender\Templates\Post;

use \InfobipSDK\Collections\{TemplateBodyArray, TemplateParamArray};
use \InfobipSDK\Enums\TemplateCategory;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class TemplateRequest extends DTO
{
    #[Required, Length(min: 0, max: 1)]
    public TemplateBodyArray $body;

    #[Required]
    public TemplateCategory $category;

    #[Pattern('^[\\p{L}0-9 ]*$'), Length(min: 1, max: 64)]
    public string $name;

    #[Length(min: 0, max: 8)]
    public TemplateParamArray $params;
}
