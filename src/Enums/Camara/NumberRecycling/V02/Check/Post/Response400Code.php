<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Camara\NumberRecycling\V02\Check\Post;

enum Response400Code: string
{
    case INVALIDARGUMENT = 'INVALID_ARGUMENT';
    case OUTOFRANGE = 'OUT_OF_RANGE';
}
