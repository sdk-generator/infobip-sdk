<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fValidationBadResponseSkippableViolations,
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fValidationBadResponseViolations
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fValidationBadResponse extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $description;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fValidationBadResponseSkippableViolations $skippableViolations;

    #[Required]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fValidationBadResponseViolations $violations;
}
