<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbMessageErrorGroup;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bMessageError extends DTO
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
