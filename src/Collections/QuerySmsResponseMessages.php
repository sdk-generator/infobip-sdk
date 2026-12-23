<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SMSResponseDetails;
use \TypedArray\TypedCollection;

final class QuerySmsResponseMessages extends TypedCollection
{
    protected SMSResponseDetails $type;
}
