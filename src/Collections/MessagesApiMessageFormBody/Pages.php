<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\MessagesApiMessageFormBody;

use \InfobipSDK\DTOs\{
    MessagesApiMessageDatePickerFormPage, MessagesApiMessageInputFormPage, MessagesApiMessageIntroFormPage,
    MessagesApiMessagePickerFormPage, MessagesApiMessageSelectFormPage
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Pages extends TypedCollection
{
    #[Discriminator('type', ['DATE_PICKER' => MessagesApiMessageDatePickerFormPage::class, 'INPUT' => MessagesApiMessageInputFormPage::class, 'INTRO' => MessagesApiMessageIntroFormPage::class, 'PICKER' => MessagesApiMessagePickerFormPage::class, 'SELECT' => MessagesApiMessageSelectFormPage::class])]
    protected MessagesApiMessageDatePickerFormPage|MessagesApiMessageInputFormPage|MessagesApiMessageIntroFormPage|MessagesApiMessagePickerFormPage|MessagesApiMessageSelectFormPage $type;
}
