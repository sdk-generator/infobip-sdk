<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class NumberVelocity extends DTO
{
    public VelocitySummary $last24Hours;

    public VelocitySummaryDetailed $last90Days;
}
