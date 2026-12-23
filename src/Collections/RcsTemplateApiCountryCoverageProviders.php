<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RcsTemplateProviderStatusDetails;
use \TypedArray\TypedCollection;

final class RcsTemplateApiCountryCoverageProviders extends TypedCollection
{
    protected RcsTemplateProviderStatusDetails $type;
}
