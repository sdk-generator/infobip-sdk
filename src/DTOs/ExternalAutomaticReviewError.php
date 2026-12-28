<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ExternalAutomaticReviewError extends DTO
{
    public string $code;

    public string $description;

    public string $justification;

    public string $recommendation;
}
