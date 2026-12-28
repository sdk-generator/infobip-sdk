<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Ccaas\Resource1\Conversations\ByConversationId\Tags;

use \SDKRuntime\Request\UriParams;

final class ByTagName extends UriParams
{
    public string $conversationId;

    public string $tagName;
}
