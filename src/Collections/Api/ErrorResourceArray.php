<?php

declare(strict_types=1);

namespace InfobipSDK\Collections\Api;

/** @extends \TypedArray\TypedArray<\InfobipSDK\DTOs\Api\ErrorResource> */
final class ErrorResourceArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \InfobipSDK\DTOs\Api\ErrorResource::class;
}
