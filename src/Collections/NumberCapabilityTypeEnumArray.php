<?php

declare(strict_types=1);

namespace InfobipSDK\Collections;

/** @extends \TypedArray\TypedArray<\InfobipSDK\Enums\NumberCapabilityTypeEnum> */
final class NumberCapabilityTypeEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \InfobipSDK\Enums\NumberCapabilityTypeEnum::class;
}
