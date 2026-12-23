<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RuleApiResponseExpression;
use \InfobipSDK\Enums\ConversationPriority;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class RuleApiResponse extends DTO
{
    public string $createdAt;

    public bool $enabled;

    public RuleApiResponseExpression $expression;

    public string $id;

    public bool $isPrivate;

    public string $name;

    #[Format('int32')]
    public int $order;

    public ConversationPriority $priority;

    public string $queueId;

    public string $queueName;

    public bool $routeOnlyDuringWorkingHours;

    public string $updatedAt;
}
