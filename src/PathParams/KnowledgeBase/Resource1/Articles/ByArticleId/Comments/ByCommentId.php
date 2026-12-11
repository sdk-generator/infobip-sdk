<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\KnowledgeBase\Resource1\Articles\ByArticleId\Comments;

final class ByCommentId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'articleId',
        'commentId',
    ];

    public string $articleId;
    public string $commentId;

    public function __construct(string $articleId, string $commentId)
    {
        $this->articleId = $articleId;
        $this->commentId = $commentId;
        $this->validateLevel('request');
    }
}
