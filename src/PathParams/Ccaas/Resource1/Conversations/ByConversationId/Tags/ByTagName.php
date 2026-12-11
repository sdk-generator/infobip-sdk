<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Ccaas\Resource1\Conversations\ByConversationId\Tags;

final class ByTagName extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'conversationId',
        'tagName',
    ];

    public string $conversationId;
    public string $tagName;

    public function __construct(string $conversationId, string $tagName)
    {
        $this->conversationId = $conversationId;
        $this->tagName = $tagName;
        $this->validateLevel('request');
    }
}
