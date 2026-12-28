<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageMixedMediaItem extends DTO
{
    public string $contentId;

    #[Required, Pattern(''), Length(min: 1)]
    public string $url;
}
