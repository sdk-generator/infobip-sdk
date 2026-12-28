<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RcsProviderTemplateApiStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsTemplateProviderStatusDetails extends DTO
{
    #[Required]
    public string $providerName;

    #[Required]
    public RcsProviderTemplateApiStatus $status;

    public string $updatedAt;
}
