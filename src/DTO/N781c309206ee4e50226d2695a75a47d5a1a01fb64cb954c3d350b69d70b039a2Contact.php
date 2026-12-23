<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2Contact extends DTO
{
    #[Required, Length(min: 0, max: 28)]
    public string $name;

    #[Required, Length(min: 0, max: 18)]
    public string $phoneNumber;
}
