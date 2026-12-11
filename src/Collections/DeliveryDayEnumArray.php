<?php

declare(strict_types=1);

namespace InfobipSDK\Collections;

/** @extends \TypedArray\TypedArray<\InfobipSDK\Enums\DeliveryDayEnum> */
final class DeliveryDayEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \InfobipSDK\Enums\DeliveryDayEnum::class;
}
