<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\V1TemplateStructureApiData\Buttons;
use \InfobipSDK\Enums\DefaultTemplateStructureApiDataType;
use \SDKRuntime\Attributes\{Discriminator, Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class V1TemplateStructureApiData extends DTO
{
    #[Required, Length(min: 1)]
    public string $body;

    #[Length(min: 1, max: 3)]
    public Buttons $buttons;

    #[Length(min: 0, max: 60)]
    public string $footer;

    #[Discriminator('format', ['DOCUMENT' => V1DocumentHeaderApiData::class, 'IMAGE' => V1ImageHeaderApiData::class, 'LOCATION' => V1LocationHeaderApiData::class, 'TEXT' => V1TextHeaderApiData::class, 'VIDEO' => V1VideoHeaderApiData::class])]
    public V1DocumentHeaderApiData|V1ImageHeaderApiData|V1LocationHeaderApiData|V1TextHeaderApiData|V1VideoHeaderApiData $header;

    #[ResponseOnly]
    public DefaultTemplateStructureApiDataType $type;
}
