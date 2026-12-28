<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MultiProductSectionContentArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TemplateMultiProductButtonContent extends DTO
{
    #[Required]
    public string $type;

    #[Required, Length(min: 1, max: 10)]
    public MultiProductSectionContentArray $sections;

    #[Length(min: 0, max: 3000)]
    public string $thumbnailProductRetailerId;
}
