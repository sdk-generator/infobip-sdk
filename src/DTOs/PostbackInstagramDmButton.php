<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\InstagramDmButtonType;
use \SDKRuntime\Models\DTO;

final class PostbackInstagramDmButton extends DTO
{
    public InstagramDmButtonType $type;

    public string $postback;

    public string $title;
}
