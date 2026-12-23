<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class N8018948352e80bbff88731d9fb43f611b84a58f2b44c304c63a8e4ae9c4bd661ReportMetadata extends DTO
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
