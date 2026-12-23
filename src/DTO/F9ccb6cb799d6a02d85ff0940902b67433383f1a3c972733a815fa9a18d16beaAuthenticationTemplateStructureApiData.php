<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaAuthenticationTemplateStructureApiDataButtons;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaAuthenticationTemplateStructureApiData extends DTO
{
    #[Required]
    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaAuthenticationBodyApiData $body;

    #[Required, Items(min: 1, max: 1)]
    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaAuthenticationTemplateStructureApiDataButtons $buttons;

    #[Required]
    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaAuthenticationFooterApiData $footer;
}
