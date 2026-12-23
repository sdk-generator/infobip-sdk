<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ContactInformationV3;
use \TypedArray\TypedCollection;

final class PersonV3ContactInformation extends TypedCollection
{
    protected ContactInformationV3 $type;
}
