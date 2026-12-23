<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11Organization extends DTO
{
    #[RequestOnly]
    public string $company;

    #[RequestOnly]
    public string $department;

    #[RequestOnly]
    public string $title;
}
