<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\InstagramDmButtonType;
use \SDKRuntime\Models\DTO;

final class UrlInstagramDmButton extends DTO
{
    public InstagramDmButtonType $type;

    public string $title;

    public string $url;
}
