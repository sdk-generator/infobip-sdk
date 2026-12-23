<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8ContactInformationEmails,
    N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8ContactInformationPhones,
    N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8ContactInformationPush
};
use \SDKRuntime\Models\DTO;

final class N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8ContactInformation extends DTO
{
    public N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8ContactInformationEmails $emails;

    public N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8ContactInformationPhones $phones;

    public N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8ContactInformationPush $push;
}
