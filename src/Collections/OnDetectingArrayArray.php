<?php

declare(strict_types=1);

namespace InfobipSDK\Collections;

/** @extends \TypedArray\TypedArray<\InfobipSDK\Collections\OnDetectingArray> */
final class OnDetectingArrayArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \InfobipSDK\Collections\OnDetectingArray::class;
}
