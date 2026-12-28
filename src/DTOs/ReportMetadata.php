<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class ReportMetadata extends DTO
{
    #[Required]
    public string $dateFrom;

    #[Required]
    public string $dateTo;

    #[Required]
    public string $expiryDate;

    #[Required]
    public string $generatedDate;

    #[Required, Format('int32')]
    public int $networkId;

    #[Required]
    public string $networkName;

    #[Required, Length(max: 64)]
    public string $reportId;
}
