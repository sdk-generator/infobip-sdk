<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2PersonUniqueFieldType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2MatchAmgModel extends DTO
{
    #[Required]
    public string $identifier;

    #[Required]
    public int $personId;

    public string $sender;

    #[Required]
    public N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2PersonUniqueFieldType $type;
}
