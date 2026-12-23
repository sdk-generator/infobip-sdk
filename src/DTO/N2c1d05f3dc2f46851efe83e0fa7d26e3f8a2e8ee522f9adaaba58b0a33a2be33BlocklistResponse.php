<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N2c1d05f3dc2f46851efe83e0fa7d26e3f8a2e8ee522f9adaaba58b0a33a2be33SourceType,
    N2c1d05f3dc2f46851efe83e0fa7d26e3f8a2e8ee522f9adaaba58b0a33a2be33ViewableChannel
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N2c1d05f3dc2f46851efe83e0fa7d26e3f8a2e8ee522f9adaaba58b0a33a2be33BlocklistResponse extends DTO
{
    #[Required]
    public string $accountKey;

    public string $campaign;

    public N2c1d05f3dc2f46851efe83e0fa7d26e3f8a2e8ee522f9adaaba58b0a33a2be33ViewableChannel $channel;

    #[Required]
    public string $createdDate;

    #[Required]
    public string $destination;

    public string $sender;

    #[Required]
    public N2c1d05f3dc2f46851efe83e0fa7d26e3f8a2e8ee522f9adaaba58b0a33a2be33SourceType $sourceType;
}
