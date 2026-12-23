<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffApiRisk;
use \SDKRuntime\Attributes\{Format, Items, Length, Pattern, Range};
use \SDKRuntime\Request\QueryParams;

final class GetValidationsQuery extends QueryParams
{
    public bool $catchAll;

    public string $cursor;

    #[Items(min: 0, max: 100)]
    public Strings $destination;

    public bool $disposable;

    public N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffApiRisk $risk;

    public bool $roleBased;

    #[Format('int32'), Range(min: 1, max: 1000)]
    public int $size;

    #[Pattern('^(true|false|unknown)$')]
    public string $validMailbox;

    public bool $validSyntax;

    public string $validatedDateFrom;

    public string $validatedDateTo;

    #[Length(min: 0, max: 200)]
    public string $validationRequestId;
}
