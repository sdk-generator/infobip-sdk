<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Email\Resource2\Validations;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\ApiRisk;
use \SDKRuntime\Attributes\{Format, Length, Pattern, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $catchAll;

    public string $cursor;

    #[Length(min: 0, max: 100)]
    public Strings $destination;

    public bool $disposable;

    public ApiRisk $risk;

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
