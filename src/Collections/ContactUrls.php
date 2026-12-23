<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Url;
use \TypedArray\TypedCollection;

final class ContactUrls extends TypedCollection
{
    protected Url $type;
}
