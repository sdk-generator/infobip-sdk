<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ArticleIdCommentIdPath extends UriParams
{
    #[Required]
    public string $articleId;

    #[Required]
    public string $commentId;
}
