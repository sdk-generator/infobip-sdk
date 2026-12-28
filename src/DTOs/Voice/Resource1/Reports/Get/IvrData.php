<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Voice\Resource1\Reports\Get;

use \SDKRuntime\Models\DTO;

final class IvrData extends DTO
{
    public string $collectedDtmfs;

    public string $collectedMappedDtmfs;

    public string $matchedSpokenInput;

    public string $scenarioId;

    public string $scenarioName;

    public string $spokenInput;
}
