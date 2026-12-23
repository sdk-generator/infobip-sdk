<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ActionType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class UriAction extends DTO
{
    public ActionType $type;

    public AltUri $altUri;

    #[Length(min: 0, max: 20)]
    public string $label;

    #[Length(min: 0, max: 1000)]
    public string $uri;
}
