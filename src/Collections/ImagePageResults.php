<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ImageResponse;
use \TypedArray\TypedCollection;

final class ImagePageResults extends TypedCollection
{
    protected ImageResponse $type;
}
