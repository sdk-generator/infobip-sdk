<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbMessageErrorGroup;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5MessageError extends DTO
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
