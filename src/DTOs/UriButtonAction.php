<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ActionType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class UriButtonAction extends DTO
{
    #[Length(min: 0, max: 20)]
    public string $label;

    public ActionType $type;

    #[Length(min: 0, max: 1000)]
    public string $uri;
}
