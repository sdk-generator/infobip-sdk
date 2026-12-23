<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\IamTagV2;
use \TypedArray\TypedCollection;

final class GetListOfTagsResponse200 extends TypedCollection
{
    protected IamTagV2 $type;
}
