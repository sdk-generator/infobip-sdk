<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbMessageErrorGroup;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181MessageError extends DTO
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
