<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ButtonFacebookTemplatePayload;

use \InfobipSDK\Enums\Messenger\Button\ButtonType;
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
