<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ResponseDetails2;
use \TypedArray\TypedCollection;

final class SendResponseMessages extends TypedCollection
{
    protected ResponseDetails2 $type;
}
