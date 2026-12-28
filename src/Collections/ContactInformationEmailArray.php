<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ContactInformationEmail;
use \TypedArray\TypedCollection;

final class ContactInformationEmailArray extends TypedCollection
{
    protected ContactInformationEmail $type;
}
