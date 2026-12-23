<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TemplateMultiProductButtonContentSections;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class TemplateMultiProductButtonContent extends DTO
{
    #[Required]
    public string $type;

    #[Items(min: 1, max: 10)]
    public TemplateMultiProductButtonContentSections $sections;

    #[Length(min: 0, max: 3000)]
    public string $thumbnailProductRetailerId;
}
