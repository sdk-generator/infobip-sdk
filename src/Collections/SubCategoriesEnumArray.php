<?php

declare(strict_types=1);

namespace InfobipSDK\Collections;

/** @extends \TypedArray\TypedArray<\InfobipSDK\Enums\SubCategoriesEnum> */
final class SubCategoriesEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \InfobipSDK\Enums\SubCategoriesEnum::class;
}
