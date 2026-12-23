<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PatchTriggerApiRequestExpression;
use \SDKRuntime\Attributes\{Format, Length};
use \SDKRuntime\Models\DTO;

final class PatchTriggerApiRequest extends DTO
{
    public PatchTriggerApiRequestExpression $expression;

    public string $formId;

    public bool $isEnabled;

    #[Format('int32')]
    public int $orderIndex;

    #[Length(min: 0, max: 100)]
    public string $title;
}
