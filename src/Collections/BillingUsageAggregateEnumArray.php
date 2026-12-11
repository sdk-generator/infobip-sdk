<?php

declare(strict_types=1);

namespace InfobipSDK\Collections;

/** @extends \TypedArray\TypedArray<\InfobipSDK\Enums\BillingUsageAggregateEnum> */
final class BillingUsageAggregateEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \InfobipSDK\Enums\BillingUsageAggregateEnum::class;
}
