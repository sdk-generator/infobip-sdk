<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ContactContentArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ContactsContent extends DTO
{
    #[Required, Length(min: 1)]
    public ContactContentArray $contacts;
}
