<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Ccaas\Resource2\Conversations\ByConversationId\Form;

use \SDKRuntime\Request\UriParams;

final class ById extends UriParams
{
    public string $conversationId;

    public string $id;
}
