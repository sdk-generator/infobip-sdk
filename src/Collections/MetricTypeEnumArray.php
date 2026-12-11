<?php

declare(strict_types=1);

namespace InfobipSDK\Collections;

/** @extends \TypedArray\TypedArray<\InfobipSDK\Enums\MetricTypeEnum> */
final class MetricTypeEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \InfobipSDK\Enums\MetricTypeEnum::class;
}
