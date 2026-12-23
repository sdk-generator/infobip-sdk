<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ToDelete;
use \TypedArray\TypedCollection;

final class BlocklistDeleteDestinations extends TypedCollection
{
    protected ToDelete $type;
}
