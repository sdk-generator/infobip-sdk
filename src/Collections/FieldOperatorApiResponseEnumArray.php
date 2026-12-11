<?php

declare(strict_types=1);

namespace InfobipSDK\Collections;

/** @extends \TypedArray\TypedArray<\InfobipSDK\Enums\FieldOperatorApiResponseEnum> */
final class FieldOperatorApiResponseEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \InfobipSDK\Enums\FieldOperatorApiResponseEnum::class;
}
