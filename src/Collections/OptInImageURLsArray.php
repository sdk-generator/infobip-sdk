<?php

declare(strict_types=1);

namespace InfobipSDK\Collections;

/** @extends \TypedArray\TypedArray<string> */
final class OptInImageURLsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = 'string';
    protected array $item_rules = [
        'minLength' => 1,
        'pattern' => '(?i)https?:\\/\\/\\S+',
    ];
}
