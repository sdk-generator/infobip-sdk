<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Ccaas\Resource2\Conversations\ByConversationId\Form;

final class ById extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'conversationId',
        'id',
    ];

    public string $conversationId;
    public string $id;

    public function __construct(string $conversationId, string $id)
    {
        $this->conversationId = $conversationId;
        $this->id = $id;
        $this->validateLevel('request');
    }
}
