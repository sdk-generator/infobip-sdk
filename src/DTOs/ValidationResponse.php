<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ApiRisk, ValidationReason};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ValidationResponse extends DTO
{
    #[Required]
    public bool $catchAll;

    public string $detailedReasons;

    public string $didYouMean;

    #[Required]
    public bool $disposable;

    public ValidationReason $reason;

    #[Required]
    public ApiRisk $risk;

    #[Required]
    public bool $roleBased;

    #[Required]
    public string $to;

    #[Required]
    public string $validMailbox;

    #[Required]
    public bool $validSyntax;
}
