<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \InfobipSDK\Collections\F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultTemplateStructureApiDataButtons;
use \InfobipSDK\Enums\Type17;
use \SDKRuntime\Attributes\{Discriminator, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultTemplateStructureApiData extends DTO
{
    #[Required]
    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaBodyApiData $body;

    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultTemplateStructureApiDataButtons $buttons;

    public stdClass $callPermissionRequest;

    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaCarouselApiData $carousel;

    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaFooterApiData $footer;

    #[Discriminator('format', ['DOCUMENT' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDocumentHeaderApiData::class, 'GIF' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaGifHeaderApiData::class, 'IMAGE' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaImageHeaderApiData::class, 'LOCATION' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaLocationHeaderApiData::class, 'TEXT' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaTextHeaderApiData::class, 'VIDEO' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaVideoHeaderApiData::class])]
    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDocumentHeaderApiData|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaGifHeaderApiData|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaImageHeaderApiData|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaLocationHeaderApiData|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaTextHeaderApiData|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaVideoHeaderApiData $header;

    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaLimitedTimeOfferApiData $limitedTimeOffer;

    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaShorteningOptionsApiData $shorteningOptions;

    #[ResponseOnly]
    public Type17 $type;
}
