<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Ccaas\Resource1\Conversations\ByConversationId\Notes;

final class ByNoteId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'conversationId',
        'noteId',
    ];

    protected const array VALIDATION = [
        'noteId' => [
            'minLength' => 1,
        ],
    ];

    public string $conversationId;
    public string $noteId {
        set {
            $this->assigning('noteId', $value);
            $this->noteId = $value;
        }
    }

    public function __construct(string $conversationId, string $noteId)
    {
        $this->conversationId = $conversationId;
        $this->noteId = $noteId;
        $this->validateLevel('request');
    }
}
