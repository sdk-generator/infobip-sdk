<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{Channel5, ContentType2, Language4};
use \SDKRuntime\Request\QueryParams;

final class GetTemplatesQuery extends QueryParams
{
    public Channel5 $channel;

    public ContentType2 $contentType;

    public string $createdAfter;

    public string $createdBefore;

    public Language4 $language;

    public string $updatedAfter;

    public string $updatedBefore;
}
