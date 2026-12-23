<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PersonSummaryUpdatedReportType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PersonSummaryUpdatedReport extends DTO
{
    #[Required]
    public string $timestamp;

    #[Required]
    public PersonSummaryUpdatedReportType $type;

    public PersonSummaryUpdatedPayload $payload;
}
