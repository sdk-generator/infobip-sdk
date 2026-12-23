<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class A012797e45a148c14a09b350fd3670874eb3f365931c630a0c2efc32c7293ff3TokenRequestModel extends DTO
{
    public string $displayName;

    #[Required, Pattern('^[\\p{L}\\p{N}\\-_+=/.]{3,64}$')]
    public string $identity;

    public int $timeToLive;
}
