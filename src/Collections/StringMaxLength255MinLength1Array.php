<?php

declare(strict_types=1);

namespace InfobipSDK\Collections;

/** @extends \TypedArray\TypedArray<string> */
final class StringMaxLength255MinLength1Array extends \TypedArray\TypedArray
{
    protected string $expected_type = 'string';
    protected array $item_rules = [
        'maxLength' => 255,
        'minLength' => 1,
    ];
}
