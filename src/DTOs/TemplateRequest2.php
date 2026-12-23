<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{TemplateRequest2Body, TemplateRequest2Params};
use \InfobipSDK\Enums\TemplateCategory;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class TemplateRequest2 extends DTO
{
    #[Required, Items(min: 0, max: 1)]
    public TemplateRequest2Body $body;

    #[Required]
    public TemplateCategory $category;

    #[Pattern('^[\\p{L}0-9 ]*$'), Length(min: 1, max: 64)]
    public string $name;

    #[Items(min: 0, max: 8)]
    public TemplateRequest2Params $params;
}
