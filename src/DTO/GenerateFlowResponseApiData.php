<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GenerateFlowResponseApiData extends DTO
{
    #[Required]
    public stdClass $generatedFlow;

    #[Required]
    public string $originalPrompt;

    #[Required]
    public string $responseId;
}
