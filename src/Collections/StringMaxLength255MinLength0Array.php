<?php

declare(strict_types=1);

namespace InfobipSDK\Collections;

/** @extends \TypedArray\TypedArray<string> */
final class StringMaxLength255MinLength0Array extends \TypedArray\TypedArray
{
    protected string $expected_type = 'string';
    protected array $item_rules = [
        'maxLength' => 255,
        'minLength' => 0,
    ];
}
