<?php

declare(strict_types=1);

namespace InfobipSDK\Collections;

/** @extends \TypedArray\TypedArray<\InfobipSDK\Enums\SimpleRegistrationEventsEnum> */
final class SimpleRegistrationEventsEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \InfobipSDK\Enums\SimpleRegistrationEventsEnum::class;
}
