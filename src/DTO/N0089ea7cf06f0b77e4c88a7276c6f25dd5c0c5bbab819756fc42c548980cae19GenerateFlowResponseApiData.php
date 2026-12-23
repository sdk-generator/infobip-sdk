<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N0089ea7cf06f0b77e4c88a7276c6f25dd5c0c5bbab819756fc42c548980cae19GenerateFlowResponseApiData extends DTO
{
    #[Required]
    public stdClass $generatedFlow;

    #[Required]
    public string $originalPrompt;

    #[Required]
    public string $responseId;
}
