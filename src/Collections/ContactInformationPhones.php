<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ContactInformationPhone;
use \TypedArray\TypedCollection;

final class ContactInformationPhones extends TypedCollection
{
    protected ContactInformationPhone $type;
}
