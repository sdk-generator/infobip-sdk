<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CountryCoverage;
use \TypedArray\TypedCollection;

final class RcsSenderLaunchStatusEventCoverage extends TypedCollection
{
    protected CountryCoverage $type;
}
