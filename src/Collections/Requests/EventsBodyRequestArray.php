<?php

declare(strict_types=1);

namespace InfobipSDK\Collections\Requests;

/** @extends \TypedArray\TypedArray<\InfobipSDK\Requests\EventsBodyRequest> */
final class EventsBodyRequestArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \InfobipSDK\Requests\EventsBodyRequest::class;
}
