<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abUpdateTriggerApiRequestExpression;
use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abUpdateTriggerApiRequest extends DTO
{
    #[Required]
    public N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abUpdateTriggerApiRequestExpression $expression;

    #[Required]
    public string $formId;

    public bool $isEnabled;

    #[Required, Format('int32')]
    public int $orderIndex;

    #[Required, Length(min: 0, max: 100)]
    public string $title;
}
