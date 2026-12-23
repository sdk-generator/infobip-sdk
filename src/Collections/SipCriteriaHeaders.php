<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\SipHeader;
use \TypedArray\TypedCollection;

final class SipCriteriaHeaders extends TypedCollection
{
    protected SipHeader $type;
}
