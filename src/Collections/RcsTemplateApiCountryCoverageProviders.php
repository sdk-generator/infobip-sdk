<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RcsTemplateProviderStatusDetails;
use \TypedArray\TypedCollection;

final class RcsTemplateApiCountryCoverageProviders extends TypedCollection
{
    protected RcsTemplateProviderStatusDetails $type;
}
