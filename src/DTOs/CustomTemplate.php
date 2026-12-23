<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CustomTemplateParagraphs;
use \InfobipSDK\Enums\{TemplateTag, ZbsTemplateType};
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class CustomTemplate extends DTO
{
    #[Required]
    public ZbsTemplateType $type;

    public TemplateButtons $buttons;

    public Images2 $image;

    public Logo $logo;

    #[Items(min: 1, max: 4)]
    public CustomTemplateParagraphs $paragraphs;

    public Table $table;

    public TemplateTag $tag;

    public Title $title;
}
