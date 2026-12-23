<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TriggerApiResponseExpression;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class TriggerApiResponse extends DTO
{
    public TriggerApiResponseExpression $expression;

    public string $formId;

    public bool $isEnabled;

    #[Format('int32')]
    public int $orderIndex;

    #[Format('int32')]
    public int $timesTriggered;

    public string $title;
}
