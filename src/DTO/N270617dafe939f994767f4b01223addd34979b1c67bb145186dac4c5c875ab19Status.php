<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N270617dafe939f994767f4b01223addd34979b1c67bb145186dac4c5c875ab19Status extends DTO
{
    #[Required]
    public string $description;

    #[Required, Format('int32')]
    public int $groupId;

    #[Required]
    public string $groupName;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $name;
}
