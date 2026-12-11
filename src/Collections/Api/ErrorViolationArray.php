<?php

declare(strict_types=1);

namespace InfobipSDK\Collections\Api;

/** @extends \TypedArray\TypedArray<\InfobipSDK\DTOs\Api\ErrorViolation> */
final class ErrorViolationArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \InfobipSDK\DTOs\Api\ErrorViolation::class;
}
