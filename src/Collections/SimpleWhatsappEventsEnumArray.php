<?php

declare(strict_types=1);

namespace InfobipSDK\Collections;

/** @extends \TypedArray\TypedArray<\InfobipSDK\Enums\SimpleWhatsappEventsEnum> */
final class SimpleWhatsappEventsEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \InfobipSDK\Enums\SimpleWhatsappEventsEnum::class;
}
