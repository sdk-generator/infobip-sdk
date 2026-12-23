<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abTriggerApiResponseExpression;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abTriggerApiResponse extends DTO
{
    public N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abTriggerApiResponseExpression $expression;

    public string $formId;

    public bool $isEnabled;

    #[Format('int32')]
    public int $orderIndex;

    #[Format('int32')]
    public int $timesTriggered;

    public string $title;
}
