<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\FormData;

use \InfobipSDK\DTOs\{DatePickerPage, InputPage, PickerPage, SelectPage};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Pages extends TypedCollection
{
    #[Discriminator('type', ['DATE_PICKER' => DatePickerPage::class, 'INPUT' => InputPage::class, 'PICKER' => PickerPage::class, 'SELECT' => SelectPage::class])]
    protected DatePickerPage|InputPage|PickerPage|SelectPage $type;
}
