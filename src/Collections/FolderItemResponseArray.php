<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FolderItemResponse;
use \TypedArray\TypedCollection;

final class FolderItemResponseArray extends TypedCollection
{
    protected FolderItemResponse $type;
}
