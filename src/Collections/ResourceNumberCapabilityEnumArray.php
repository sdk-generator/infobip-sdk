<?php

declare(strict_types=1);

namespace InfobipSDK\Collections;

/** @extends \TypedArray\TypedArray<\InfobipSDK\Enums\ResourceNumberCapabilityEnum> */
final class ResourceNumberCapabilityEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \InfobipSDK\Enums\ResourceNumberCapabilityEnum::class;
}
