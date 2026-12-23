<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2DialogInformation extends DTO
{
    #[Required]
    public int $id;

    #[Required]
    public string $name;
}
