<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2CreateRuleApiRequestExpression;
use \InfobipSDK\Enums\E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ConversationPriority;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2CreateRuleApiRequest extends DTO
{
    public bool $enabled;

    #[Required]
    public E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2CreateRuleApiRequestExpression $expression;

    #[Length(min: 0, max: 255)]
    public string $name;

    public E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ConversationPriority $priority;

    #[Required, Length(min: 0, max: 255)]
    public string $queueId;

    public bool $routeOnlyDuringWorkingHours;
}
