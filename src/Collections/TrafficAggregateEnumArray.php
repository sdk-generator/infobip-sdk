<?php

declare(strict_types=1);

namespace InfobipSDK\Collections;

/** @extends \TypedArray\TypedArray<\InfobipSDK\Enums\TrafficAggregateEnum> */
final class TrafficAggregateEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \InfobipSDK\Enums\TrafficAggregateEnum::class;
}
