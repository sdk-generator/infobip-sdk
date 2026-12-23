<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class DispositionBasicInfoFieldApiResponse extends DTO
{
    public string $dispositionId;

    public string $dispositionValue;

    public string $fieldId;
}
