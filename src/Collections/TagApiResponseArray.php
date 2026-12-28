<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TagApiResponse;
use \TypedArray\TypedCollection;

final class TagApiResponseArray extends TypedCollection
{
    protected TagApiResponse $type;
}
