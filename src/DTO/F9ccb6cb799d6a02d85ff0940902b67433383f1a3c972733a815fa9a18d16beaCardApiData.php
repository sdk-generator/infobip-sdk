<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaCardApiDataButtons;
use \SDKRuntime\Attributes\{Discriminator, Items, Required};
use \SDKRuntime\Models\DTO;

final class F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaCardApiData extends DTO
{
    #[Required]
    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaBodyApiData $body;

    #[Required, Items(min: 1, max: 2)]
    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaCardApiDataButtons $buttons;

    #[Discriminator('format', ['DOCUMENT' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDocumentHeaderApiData::class, 'GIF' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaGifHeaderApiData::class, 'IMAGE' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaImageHeaderApiData::class, 'LOCATION' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaLocationHeaderApiData::class, 'TEXT' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaTextHeaderApiData::class, 'VIDEO' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaVideoHeaderApiData::class]), Required]
    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDocumentHeaderApiData|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaGifHeaderApiData|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaImageHeaderApiData|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaLocationHeaderApiData|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaTextHeaderApiData|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaVideoHeaderApiData $header;
}
