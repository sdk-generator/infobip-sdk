<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \InfobipSDK\Collections\DefaultTemplateStructureApiData\Buttons;
use \InfobipSDK\Enums\DefaultTemplateStructureApiDataType;
use \SDKRuntime\Attributes\{Discriminator, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class DefaultTemplateStructureApiData extends DTO
{
    #[Required]
    public BodyApiData $body;

    public Buttons $buttons;

    public stdClass $callPermissionRequest;

    public CarouselApiData $carousel;

    public FooterApiData $footer;

    #[Discriminator('format', ['DOCUMENT' => DocumentHeaderApiData::class, 'GIF' => GifHeaderApiData::class, 'IMAGE' => ImageHeaderApiData::class, 'LOCATION' => LocationHeaderApiData::class, 'TEXT' => TextHeaderApiData::class, 'VIDEO' => VideoHeaderApiData::class])]
    public DocumentHeaderApiData|GifHeaderApiData|ImageHeaderApiData|LocationHeaderApiData|TextHeaderApiData|VideoHeaderApiData $header;

    public LimitedTimeOfferApiData $limitedTimeOffer;

    public ShorteningOptionsApiData $shorteningOptions;

    #[ResponseOnly]
    public DefaultTemplateStructureApiDataType $type;
}
