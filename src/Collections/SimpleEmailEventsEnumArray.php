<?php

declare(strict_types=1);

namespace InfobipSDK\Collections;

/** @extends \TypedArray\TypedArray<\InfobipSDK\Enums\SimpleEmailEventsEnum> */
final class SimpleEmailEventsEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \InfobipSDK\Enums\SimpleEmailEventsEnum::class;
}
