<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\InstagramDmButtonType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UrlInstagramDmButton extends DTO
{
    public InstagramDmButtonType $type;

    #[Required]
    public string $title;

    #[Required]
    public string $url;
}
