<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TagApiResponse;
use \TypedArray\TypedCollection;

final class TagsApiResponseTags extends TypedCollection
{
    protected TagApiResponse $type;
}
