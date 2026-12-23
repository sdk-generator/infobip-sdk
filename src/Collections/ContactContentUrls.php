<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\UrlContent;
use \TypedArray\TypedCollection;

final class ContactContentUrls extends TypedCollection
{
    protected UrlContent $type;
}
