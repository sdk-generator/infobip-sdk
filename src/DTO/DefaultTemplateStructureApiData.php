<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \InfobipSDK\Collections\DefaultTemplateStructureApiDataButtons;
use \InfobipSDK\Enums\Type19;
use \SDKRuntime\Attributes\{Discriminator, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class DefaultTemplateStructureApiData extends DTO
{
    #[Required]
    public BodyApiData $body;

    public DefaultTemplateStructureApiDataButtons $buttons;

    public stdClass $callPermissionRequest;

    public CarouselApiData $carousel;

    public FooterApiData $footer;

    #[Discriminator('format', ['DOCUMENT' => DocumentHeaderApiData::class, 'GIF' => GifHeaderApiData::class, 'IMAGE' => ImageHeaderApiData::class, 'LOCATION' => LocationHeaderApiData::class, 'TEXT' => TextHeaderApiData::class, 'VIDEO' => VideoHeaderApiData::class])]
    public DocumentHeaderApiData|GifHeaderApiData|ImageHeaderApiData|LocationHeaderApiData|TextHeaderApiData|VideoHeaderApiData $header;

    public LimitedTimeOfferApiData $limitedTimeOffer;

    public ShorteningOptionsApiData $shorteningOptions;

    #[ResponseOnly]
    public Type19 $type;
}
