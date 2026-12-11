<?php

declare(strict_types=1);

namespace InfobipSDK\Collections;

/** @extends \TypedArray\TypedArray<\stdClass> */
final class OnDetectingArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \stdClass::class;
}
