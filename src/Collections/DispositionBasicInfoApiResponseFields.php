<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\DispositionBasicInfoFieldApiResponse;
use \TypedArray\TypedCollection;

final class DispositionBasicInfoApiResponseFields extends TypedCollection
{
    protected DispositionBasicInfoFieldApiResponse $type;
}
