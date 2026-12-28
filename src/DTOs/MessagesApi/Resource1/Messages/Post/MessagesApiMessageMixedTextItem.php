<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\MessagesApi\Resource1\Messages\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageMixedTextItem extends DTO
{
    public string $contentId;

    #[Required, Length(min: 1)]
    public string $text;
}
