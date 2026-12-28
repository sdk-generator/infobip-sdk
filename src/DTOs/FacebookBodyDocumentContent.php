<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FacebookBodyContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class FacebookBodyDocumentContent extends DTO
{
    #[Required]
    public FacebookBodyContentType $type;

    #[Required, Length(min: 0, max: 800)]
    public string $url;
}
