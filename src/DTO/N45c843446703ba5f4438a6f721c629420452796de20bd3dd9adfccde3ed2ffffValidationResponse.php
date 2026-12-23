<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffApiRisk,
    N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffValidationReason
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffValidationResponse extends DTO
{
    #[Required]
    public bool $catchAll;

    public string $detailedReasons;

    public string $didYouMean;

    #[Required]
    public bool $disposable;

    public N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffValidationReason $reason;

    #[Required]
    public N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffApiRisk $risk;

    #[Required]
    public bool $roleBased;

    #[Required]
    public string $to;

    #[Required]
    public string $validMailbox;

    #[Required]
    public bool $validSyntax;
}
