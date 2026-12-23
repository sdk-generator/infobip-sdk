<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2RuleApiResponseExpression;
use \InfobipSDK\Enums\E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ConversationPriority;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2RuleApiResponse extends DTO
{
    public string $createdAt;

    public bool $enabled;

    public E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2RuleApiResponseExpression $expression;

    public string $id;

    public bool $isPrivate;

    public string $name;

    #[Format('int32')]
    public int $order;

    public E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ConversationPriority $priority;

    public string $queueId;

    public string $queueName;

    public bool $routeOnlyDuringWorkingHours;

    public string $updatedAt;
}
