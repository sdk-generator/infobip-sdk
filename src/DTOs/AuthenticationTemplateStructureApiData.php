<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AuthenticationTemplateStructureApiData\Buttons;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AuthenticationTemplateStructureApiData extends DTO
{
    #[Required]
    public AuthenticationBodyApiData $body;

    #[Required, Length(min: 1, max: 1)]
    public Buttons $buttons;

    #[Required]
    public AuthenticationFooterApiData $footer;
}
