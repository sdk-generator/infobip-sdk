<?php

declare(strict_types=1);

namespace InfobipSDK\Collections;

/** @extends \TypedArray\TypedArray<\InfobipSDK\Enums\TenDlcUseCaseEnum> */
final class TenDlcUseCaseEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \InfobipSDK\Enums\TenDlcUseCaseEnum::class;
}
