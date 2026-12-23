<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\WebsiteWebAddress;
use \TypedArray\TypedCollection;

final class CreateRcsSenderApiRequestWebsites extends TypedCollection
{
    protected WebsiteWebAddress $type;
}
