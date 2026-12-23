<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\V1TemplateStructureApiDataButtons;
use \InfobipSDK\Enums\V1TemplateStructureApiDataType;
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class V1TemplateStructureApiData extends DTO
{
    #[Required, Length(min: 1)]
    public string $body;

    #[Items(min: 1, max: 3)]
    public V1TemplateStructureApiDataButtons $buttons;

    #[Length(min: 0, max: 60)]
    public string $footer;

    #[Discriminator('format', ['DOCUMENT' => V1DocumentHeaderApiData::class, 'IMAGE' => V1ImageHeaderApiData::class, 'LOCATION' => V1LocationHeaderApiData::class, 'TEXT' => V1TextHeaderApiData::class, 'VIDEO' => V1VideoHeaderApiData::class])]
    public V1DocumentHeaderApiData|V1ImageHeaderApiData|V1LocationHeaderApiData|V1TextHeaderApiData|V1VideoHeaderApiData $header;

    #[ResponseOnly]
    public V1TemplateStructureApiDataType $type;
}
