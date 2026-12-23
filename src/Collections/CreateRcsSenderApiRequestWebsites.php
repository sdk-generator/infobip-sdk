<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\WebsiteWebAddress;
use \TypedArray\TypedCollection;

final class CreateRcsSenderApiRequestWebsites extends TypedCollection
{
    protected WebsiteWebAddress $type;
}
