<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{ContactInformationEmailArray, ContactInformationPhoneArray, PushApiInstanceArray};
use \SDKRuntime\Models\DTO;

final class ContactInformation extends DTO
{
    public ContactInformationEmailArray $emails;

    public ContactInformationPhoneArray $phones;

    public PushApiInstanceArray $push;
}
