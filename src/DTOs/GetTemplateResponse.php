<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class GetTemplateResponse extends DTO
{
    #[Required]
    public string $name;

    #[Discriminator('type', ['IMAGE' => ImageTemplate::class, 'IMAGE_WIDE' => ImageWideTemplate::class, 'ITEM_LIST' => ItemListTemplate::class, 'TEXT' => TextTemplate::class]), Required]
    public ImageTemplate|ImageWideTemplate|ItemListTemplate|TextTemplate $templateContent;
}
