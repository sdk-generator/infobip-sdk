<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ConversationIdTagNamePath extends UriParams
{
    #[Required]
    public string $conversationId;

    #[Required]
    public string $tagName;
}
