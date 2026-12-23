<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CreateRuleApiRequestExpression;
use \InfobipSDK\Enums\ConversationPriority;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateRuleApiRequest extends DTO
{
    public bool $enabled;

    #[Required]
    public CreateRuleApiRequestExpression $expression;

    #[Length(min: 0, max: 255)]
    public string $name;

    public ConversationPriority $priority;

    #[Required, Length(min: 0, max: 255)]
    public string $queueId;

    public bool $routeOnlyDuringWorkingHours;
}
