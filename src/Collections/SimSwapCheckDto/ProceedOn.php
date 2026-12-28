<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\SimSwapCheckDto;

use \InfobipSDK\Enums\SimSwapProceedOnDto;
use \TypedArray\TypedCollection;

final class ProceedOn extends TypedCollection
{
    protected SimSwapProceedOnDto $type;
}
