<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ContactContentAddresses,
    F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ContactContentEmails,
    F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ContactContentPhones,
    F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ContactContentUrls
};
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ContactContent extends DTO
{
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ContactContentAddresses $addresses;

    #[Pattern('([12]\\d{3}-(0[1-9]|1[0-2])-(0[1-9]|[12]\\d|3[01]))')]
    public string $birthday;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ContactContentEmails $emails;

    #[Required]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2NameContent $name;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2OrganizationContent $org;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ContactContentPhones $phones;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ContactContentUrls $urls;
}
