<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\ContentType2;
use \InfobipSDK\Enums\Ccaas\Resource1\Templates\Get\{QueryChannel, QueryLanguage};
use \SDKRuntime\Request\QueryParams;

final class GetTemplatesQuery extends QueryParams
{
    public QueryChannel $channel;

    public ContentType2 $contentType;

    public string $createdAfter;

    public string $createdBefore;

    public QueryLanguage $language;

    public string $updatedAfter;

    public string $updatedBefore;
}
