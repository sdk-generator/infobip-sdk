<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{
    Channel3, E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ContentType, Language2
};
use \SDKRuntime\Request\QueryParams;

final class GetTemplatesQuery extends QueryParams
{
    public Channel3 $channel;

    public E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ContentType $contentType;

    public string $createdAfter;

    public string $createdBefore;

    public Language2 $language;

    public string $updatedAfter;

    public string $updatedBefore;
}
