<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ApiRisk, ValidationReason};
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class GetValidation extends DTO
{
    #[Required]
    public string $bulkValidationDate;

    #[Required]
    public bool $catchAll;

    #[Required]
    public string $destination;

    public string $detailedReasons;

    public string $didYouMean;

    #[Required]
    public bool $disposable;

    public ValidationReason $reason;

    #[Required]
    public ApiRisk $risk;

    #[Required]
    public bool $roleBased;

    #[Required, Pattern('^(true|false|unknown)$')]
    public string $validMailbox;

    #[Required]
    public bool $validSyntax;

    public string $validationRequestId;
}
