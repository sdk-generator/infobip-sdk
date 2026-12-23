<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ContactInformationEmail;
use \TypedArray\TypedCollection;

final class ContactInformationEmails extends TypedCollection
{
    protected ContactInformationEmail $type;
}
