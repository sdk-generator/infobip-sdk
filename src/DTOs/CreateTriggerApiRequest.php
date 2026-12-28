<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CreateTriggerApiRequest\Expression;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateTriggerApiRequest extends DTO
{
    #[Required]
    public Expression $expression;

    #[Required]
    public string $formId;

    public bool $isEnabled;

    #[Required, Length(min: 0, max: 100)]
    public string $title;
}
