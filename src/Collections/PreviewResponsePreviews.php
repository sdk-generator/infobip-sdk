<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Preview;
use \TypedArray\TypedCollection;

final class PreviewResponsePreviews extends TypedCollection
{
    protected Preview $type;
}
