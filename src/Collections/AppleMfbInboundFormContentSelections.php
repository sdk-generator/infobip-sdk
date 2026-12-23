<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{
    DatePickerSelectionInboundContent, InputSelectionInboundContent, MultiSelectSelectionInboundContent,
    PickerSelectionInboundContent, SelectSelectionInboundContent
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class AppleMfbInboundFormContentSelections extends TypedCollection
{
    #[Discriminator('type', ['DATE_PICKER' => DatePickerSelectionInboundContent::class, 'INPUT' => InputSelectionInboundContent::class, 'MULTI_SELECT' => MultiSelectSelectionInboundContent::class, 'PICKER' => PickerSelectionInboundContent::class, 'SELECT' => SelectSelectionInboundContent::class])]
    protected DatePickerSelectionInboundContent|InputSelectionInboundContent|MultiSelectSelectionInboundContent|PickerSelectionInboundContent|SelectSelectionInboundContent $type;
}
