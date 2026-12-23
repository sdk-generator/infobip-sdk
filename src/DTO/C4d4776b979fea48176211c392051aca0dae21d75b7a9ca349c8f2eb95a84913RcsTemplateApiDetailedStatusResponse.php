<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsTemplateApiDetailedStatusResponseCoverage;
use \InfobipSDK\Enums\C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsTemplateApiStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsTemplateApiDetailedStatusResponse extends DTO
{
    #[Required]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsTemplateApiDetailedStatusResponseCoverage $coverage;

    #[Required]
    public string $name;

    #[Required]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsTemplateApiStatus $status;
}
