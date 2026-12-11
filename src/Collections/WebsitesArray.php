<?php

declare(strict_types=1);

namespace InfobipSDK\Collections;

/** @extends \TypedArray\TypedArray<string> */
final class WebsitesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = 'string';
    protected array $item_rules = [
        'maxLength' => 256,
        'minLength' => 0,
        'pattern' => '',
    ];
}
