<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SearchResult;
use \TypedArray\TypedCollection;

final class SearchResultArray extends TypedCollection
{
    protected SearchResult $type;
}
