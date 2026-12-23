<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\MessageResponseMessageResponseDetails4;
use \TypedArray\TypedCollection;

final class EmailResponseMessages extends TypedCollection
{
    protected MessageResponseMessageResponseDetails4 $type;
}
