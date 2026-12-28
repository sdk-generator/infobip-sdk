<?php
declare(strict_types=1);

namespace InfobipSDK\Path\KnowledgeBase\Resource1\Articles\ByArticleId\Comments;

use \SDKRuntime\Request\UriParams;

final class ByCommentId extends UriParams
{
    public string $articleId;

    public string $commentId;
}
