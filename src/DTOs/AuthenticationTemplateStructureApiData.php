<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AuthenticationTemplateStructureApiDataButtons;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class AuthenticationTemplateStructureApiData extends DTO
{
    #[Required]
    public AuthenticationBodyApiData $body;

    #[Required, Items(min: 1, max: 1)]
    public AuthenticationTemplateStructureApiDataButtons $buttons;

    #[Required]
    public AuthenticationFooterApiData $footer;
}
