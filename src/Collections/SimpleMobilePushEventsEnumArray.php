<?php

declare(strict_types=1);

namespace InfobipSDK\Collections;

/** @extends \TypedArray\TypedArray<\InfobipSDK\Enums\SimpleMobilePushEventsEnum> */
final class SimpleMobilePushEventsEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \InfobipSDK\Enums\SimpleMobilePushEventsEnum::class;
}
