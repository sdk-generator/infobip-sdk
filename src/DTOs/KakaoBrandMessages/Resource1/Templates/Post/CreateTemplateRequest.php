<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\KakaoBrandMessages\Resource1\Templates\Post;

use \InfobipSDK\DTOs\{ImageTemplate, ImageWideTemplate, ItemListTemplate, TextTemplate};
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateTemplateRequest extends DTO
{
    public bool $isAdult;

    #[Required, Length(min: 1, max: 200)]
    public string $name;

    #[Length(min: 1, max: 40)]
    public string $sender;

    #[Length(min: 1, max: 40)]
    public string $senderGroup;

    #[Discriminator('type', ['IMAGE' => ImageTemplate::class, 'IMAGE_WIDE' => ImageWideTemplate::class, 'ITEM_LIST' => ItemListTemplate::class, 'TEXT' => TextTemplate::class]), Required]
    public ImageTemplate|ImageWideTemplate|ItemListTemplate|TextTemplate $templateContent;
}
