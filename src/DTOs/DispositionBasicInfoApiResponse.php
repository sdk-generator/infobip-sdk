<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DispositionBasicInfoFieldApiResponseArray;
use \SDKRuntime\Models\DTO;

final class DispositionBasicInfoApiResponse extends DTO
{
    public string $conversationId;

    public DispositionBasicInfoFieldApiResponseArray $fields;

    public string $formId;
}
