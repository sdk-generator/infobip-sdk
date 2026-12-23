<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\SMSResponseDetails;
use \TypedArray\TypedCollection;

final class SMSResponseMessages extends TypedCollection
{
    protected SMSResponseDetails $type;
}
