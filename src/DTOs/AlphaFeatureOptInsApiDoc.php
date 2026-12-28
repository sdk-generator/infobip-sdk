<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class AlphaFeatureOptInsApiDoc extends DTO
{
    public bool $documentPrefill;

    public bool $structuredFeedback;
}
