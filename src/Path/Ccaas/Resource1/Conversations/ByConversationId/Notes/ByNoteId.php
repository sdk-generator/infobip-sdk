<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Ccaas\Resource1\Conversations\ByConversationId\Notes;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByNoteId extends UriParams
{
    public string $conversationId;

    #[Length(min: 1)]
    public string $noteId;
}
