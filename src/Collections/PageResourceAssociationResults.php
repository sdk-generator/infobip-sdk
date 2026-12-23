<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ResourceAssociationResponse;
use \TypedArray\TypedCollection;

final class PageResourceAssociationResults extends TypedCollection
{
    protected ResourceAssociationResponse $type;
}
