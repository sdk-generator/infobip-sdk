<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbMessageErrorGroup;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0MessageError extends DTO
{
    public string $description;

    #[Format('int32')]
    public int $groupId;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbMessageErrorGroup $groupName;

    #[Format('int32')]
    public int $id;

    public string $name;

    public bool $permanent;
}
