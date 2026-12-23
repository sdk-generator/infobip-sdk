<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\TagApiResponse;
use \TypedArray\TypedCollection;

final class TagsApiResponseTags extends TypedCollection
{
    protected TagApiResponse $type;
}
