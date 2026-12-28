<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SearchResponse;
use \TypedArray\TypedCollection;

final class SearchResponseArray extends TypedCollection
{
    protected SearchResponse $type;
}
