<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\SearchResult;
use \TypedArray\TypedCollection;

final class SearchAuditLogsResponse200 extends TypedCollection
{
    protected SearchResult $type;
}
