<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Ccaas\Resource1\Templates;

use \InfobipSDK\Enums\Ccaas\Resource1\Conversations\ByConversationId\Messages\Get\ContentType;
use \InfobipSDK\Enums\Ccaas\Resource1\Templates\Get\{QueryChannel, QueryLanguage};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public QueryChannel $channel;

    public ContentType $contentType;

    public string $createdAfter;

    public string $createdBefore;

    public QueryLanguage $language;

    public string $updatedAfter;

    public string $updatedBefore;
}
