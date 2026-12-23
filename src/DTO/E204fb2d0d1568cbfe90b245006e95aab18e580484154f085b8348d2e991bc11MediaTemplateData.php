<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11MediaTemplateDataButtons;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11MediaTemplateData extends DTO
{
    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11MediaTemplateBodyContent $body;

    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11MediaTemplateDataButtons $buttons;

    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11MediaTemplateHeaderContent $header;
}
