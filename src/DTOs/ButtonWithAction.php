<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ButtonWithAction extends DTO
{
    #[Required, Length(min: 0, max: 1000)]
    public string $action;

    #[Required, Length(min: 1, max: 30)]
    public string $title;
}
