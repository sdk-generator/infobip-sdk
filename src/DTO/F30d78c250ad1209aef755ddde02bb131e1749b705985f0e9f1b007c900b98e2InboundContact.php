<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InboundContactAddresses,
    F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InboundContactEmails,
    F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InboundContactPhones,
    F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InboundContactUrls
};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InboundContact extends DTO
{
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InboundContactAddresses $addresses;

    public string $birthday;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InboundContactEmails $emails;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InboundName $name;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2Organization $org;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InboundContactPhones $phones;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InboundContactUrls $urls;
}
