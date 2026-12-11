<?php

declare(strict_types=1);

namespace InfobipSDK\Collections;

/** @extends \TypedArray\TypedArray<\InfobipSDK\Enums\PromotionMethodTypeEnum> */
final class PromotionMethodTypeEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \InfobipSDK\Enums\PromotionMethodTypeEnum::class;
}
