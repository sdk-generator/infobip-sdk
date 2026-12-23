<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaV1TemplateStructureApiDataButtons;
use \InfobipSDK\Enums\Type17;
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaV1TemplateStructureApiData extends DTO
{
    #[Required, Length(min: 1)]
    public string $body;

    #[Items(min: 1, max: 3)]
    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaV1TemplateStructureApiDataButtons $buttons;

    #[Length(min: 0, max: 60)]
    public string $footer;

    #[Discriminator('format', ['DOCUMENT' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaV1DocumentHeaderApiData::class, 'IMAGE' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaV1ImageHeaderApiData::class, 'LOCATION' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaV1LocationHeaderApiData::class, 'TEXT' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaV1TextHeaderApiData::class, 'VIDEO' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaV1VideoHeaderApiData::class])]
    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaV1DocumentHeaderApiData|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaV1ImageHeaderApiData|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaV1LocationHeaderApiData|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaV1TextHeaderApiData|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaV1VideoHeaderApiData $header;

    #[ResponseOnly]
    public Type17 $type;
}
