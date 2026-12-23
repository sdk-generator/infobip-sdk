<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{ContactInformationEmails, ContactInformationPhones, ContactInformationPush};
use \SDKRuntime\Models\DTO;

final class ContactInformation extends DTO
{
    public ContactInformationEmails $emails;

    public ContactInformationPhones $phones;

    public ContactInformationPush $push;
}
