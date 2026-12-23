<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class ConversationIdNoteIdPath extends UriParams
{
    #[Required]
    public string $conversationId;

    #[Required, Length(min: 1)]
    public string $noteId;
}
