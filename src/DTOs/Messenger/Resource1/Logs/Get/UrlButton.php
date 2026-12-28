<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Messenger\Resource1\Logs\Get;

use \InfobipSDK\Enums\Messenger\Resource1\Logs\Get\ButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UrlButton extends DTO
{
    public ButtonType $type;

    #[Required, Length(min: 1)]
    public string $title;

    #[Required, Length(min: 1)]
    public string $url;
}
