<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11ContactAddresses,
    E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11ContactEmails,
    E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11ContactPhones,
    E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11ContactUrls
};
use \SDKRuntime\Attributes\{Pattern, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11Contact extends DTO
{
    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11ContactAddresses $addresses;

    #[RequestOnly, Pattern('([12]\\d{3}-(0[1-9]|1[0-2])-(0[1-9]|[12]\\d|3[01]))')]
    public string $birthday;

    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11ContactEmails $emails;

    #[RequestOnly, Required]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11Name $name;

    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11Organization $org;

    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11ContactPhones $phones;

    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11ContactUrls $urls;
}
