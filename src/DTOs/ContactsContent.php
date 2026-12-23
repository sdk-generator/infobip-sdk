<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ContactsContentContacts;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ContactsContent extends DTO
{
    #[Required, Items(min: 1)]
    public ContactsContentContacts $contacts;
}
