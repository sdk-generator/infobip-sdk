<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11OmniChannel;
use \SDKRuntime\Models\DTO;

final class E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11Step extends DTO
{
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11OmniChannel $channel;

    public string $from;
}
