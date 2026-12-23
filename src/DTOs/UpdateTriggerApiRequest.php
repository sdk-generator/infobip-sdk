<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\UpdateTriggerApiRequestExpression;
use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class UpdateTriggerApiRequest extends DTO
{
    #[Required]
    public UpdateTriggerApiRequestExpression $expression;

    #[Required]
    public string $formId;

    public bool $isEnabled;

    #[Required, Format('int32')]
    public int $orderIndex;

    #[Required, Length(min: 0, max: 100)]
    public string $title;
}
