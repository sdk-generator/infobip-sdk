# Infobip SDK for PHP: operations

[All 1,001 operations](#operation-index) are available under `InfobipSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`WorkingHoursApiRequest`](../src/DTOs/WorkingHoursApiRequest.php) in this SDK.

```php
use \InfobipSDK\DTOs\WorkingHoursApiRequest;
```

See the [conversation metadata example](../README.md#conversation-metadata) and the [working hours example](#working-hours).

Equivalent records share a declaration. For example, `MessageResultAsTo`, `MessageResultAsCc` and `MessageResultAsBcc` use the same [`Status`](../src/DTOs/Status.php). The email log uses [`EmailLog\Status`](../src/DTOs/EmailLog/Status.php) because it has different fields. For call routing, import [`RecordingMetadata\CallRecording`](../src/DTOs/RecordingMetadata/CallRecording.php). Both the listing and deletion operations use this declaration through their response models.

## Enum example

For [`AgentStatus`](../src/DTOs/AgentStatus.php), check that `group` is set before comparing it with [`AgentStatusGroup`](../src/Enums/AgentStatusGroup.php). This example uses the wire value `ACTIVE`.

```php
use \InfobipSDK\Enums\AgentStatusGroup;

$matches = isset($record->group) && $record->group === AgentStatusGroup::ACTIVE;
```

## Working hours

Infobip's OpenAPI example for `POST /ccaas/1/working-hours` places `startTime`, `endTime` and `enabled` under each uppercase weekday. The upstream schema instead put these fields directly on `workWeek` and constrained the object to one of seven strings. The [local contract](../contract/infobip.json) uses the day names as required properties of `WorkWeek`. Each refers to `DailyWorkingHoursApiModel`. Both requests and responses use the same definition. Preserve this correction when refreshing the contract and run [WorkingHoursTest](../Tests/WorkingHoursTest.php) against the new examples.

Given a decoded request object `$data` with a complete week and a configured `$connector`, edit the hours in minutes from midnight. The permitted range is 0 through 1440.

```php
use \InfobipSDK\Api\Ccaas\Resource1\WorkingHoursApi;
use \InfobipSDK\DTOs\WorkingHoursApiRequest;

$hours = WorkingHoursApiRequest::hydrate($data);
$hours->workWeek->MONDAY->startTime = 480;
$hours->workWeek->MONDAY->endTime = 1020;
$hours->workWeek->SUNDAY->enabled = false;

$created = WorkingHoursApi::post($hours, $connector);
```

`patchById()` and `putById()` also accept a complete `WorkingHoursApiRequest`. Disabling a day keeps its start and end times in the payload.

## Operation index

| Operation | HTTP | Path | Method under `InfobipSDK\Api` |
| --- | --- | --- | --- |
| Get all 2FA applications | GET | `/2fa/2/applications` | [`N2fa\Resource2\ApplicationsApi::get()`](../src/Api/N2fa/Resource2/ApplicationsApi.php#L24) |
| Create 2FA application | POST | `/2fa/2/applications` | [`N2fa\Resource2\ApplicationsApi::post()`](../src/Api/N2fa/Resource2/ApplicationsApi.php#L54) |
| Get 2FA application | GET | `/2fa/2/applications/{appId}` | [`N2fa\Resource2\ApplicationsApi::getByAppId()`](../src/Api/N2fa/Resource2/ApplicationsApi.php#L88) |
| Update 2FA application | PUT | `/2fa/2/applications/{appId}` | [`N2fa\Resource2\ApplicationsApi::putByAppId()`](../src/Api/N2fa/Resource2/ApplicationsApi.php#L120) |
| Create 2FA Email message template | POST | `/2fa/2/applications/{appId}/email/messages` | [`N2fa\Resource2\Applications\ByAppId\Email\MessagesApi::postByAppId()`](../src/Api/N2fa/Resource2/Applications/ByAppId/Email/MessagesApi.php#L23) |
| Update 2FA Email message template | PUT | `/2fa/2/applications/{appId}/email/messages/{msgId}` | [`N2fa\Resource2\Applications\ByAppId\Email\MessagesApi::putByAppIdAndMsgId()`](../src/Api/N2fa/Resource2/Applications/ByAppId/Email/MessagesApi.php#L59) |
| Get all 2FA message templates | GET | `/2fa/2/applications/{appId}/messages` | [`N2fa\Resource2\Applications\ByAppId\MessagesApi::getByAppId()`](../src/Api/N2fa/Resource2/Applications/ByAppId/MessagesApi.php#L25) |
| Create 2FA SMS or Voice message template | POST | `/2fa/2/applications/{appId}/messages` | [`N2fa\Resource2\Applications\ByAppId\MessagesApi::postByAppId()`](../src/Api/N2fa/Resource2/Applications/ByAppId/MessagesApi.php#L57) |
| Get 2FA message template | GET | `/2fa/2/applications/{appId}/messages/{msgId}` | [`N2fa\Resource2\Applications\ByAppId\MessagesApi::getByAppIdAndMsgId()`](../src/Api/N2fa/Resource2/Applications/ByAppId/MessagesApi.php#L93) |
| Update 2FA SMS or Voice message template | PUT | `/2fa/2/applications/{appId}/messages/{msgId}` | [`N2fa\Resource2\Applications\ByAppId\MessagesApi::putByAppIdAndMsgId()`](../src/Api/N2fa/Resource2/Applications/ByAppId/MessagesApi.php#L125) |
| Get 2FA verification status | GET | `/2fa/2/applications/{appId}/verifications` | [`N2fa\Resource2\Applications\ByAppId\VerificationsApi::getByAppId()`](../src/Api/N2fa/Resource2/Applications/ByAppId/VerificationsApi.php#L18) |
| Send 2FA PIN code over SMS | POST | `/2fa/2/pin` | [`N2fa\Resource2\PinApi::post()`](../src/Api/N2fa/Resource2/PinApi.php#L20) |
| Send 2FA PIN code over Email | POST | `/2fa/2/pin/email` | [`N2fa\Resource2\Pin\EmailApi::post()`](../src/Api/N2fa/Resource2/Pin/EmailApi.php#L19) |
| Send 2FA PIN code over Voice | POST | `/2fa/2/pin/voice` | [`N2fa\Resource2\Pin\VoiceApi::post()`](../src/Api/N2fa/Resource2/Pin/VoiceApi.php#L19) |
| Resend 2FA PIN code over SMS | POST | `/2fa/2/pin/{pinId}/resend` | [`N2fa\Resource2\Pin\ByPinId\ResendApi::postByPinId()`](../src/Api/N2fa/Resource2/Pin/ByPinId/ResendApi.php#L19) |
| Resend 2FA PIN code over Email | POST | `/2fa/2/pin/{pinId}/resend/email` | [`N2fa\Resource2\Pin\ByPinId\Resend\EmailApi::postByPinId()`](../src/Api/N2fa/Resource2/Pin/ByPinId/Resend/EmailApi.php#L19) |
| Resend 2FA PIN code over Voice | POST | `/2fa/2/pin/{pinId}/resend/voice` | [`N2fa\Resource2\Pin\ByPinId\Resend\VoiceApi::postByPinId()`](../src/Api/N2fa/Resource2/Pin/ByPinId/Resend/VoiceApi.php#L19) |
| Verify a PIN | POST | `/2fa/2/pin/{pinId}/verify` | [`N2fa\Resource2\Pin\ByPinId\VerifyApi::postByPinId()`](../src/Api/N2fa/Resource2/Pin/ByPinId/VerifyApi.php#L19) |
| Get current account balance | GET | `/account/1/balance` | [`Account\Resource1\BalanceApi::get()`](../src/Api/Account/Resource1/BalanceApi.php#L14) |
| Get remaining free messages | GET | `/account/1/free-messages` | [`Account\Resource1\FreeMessagesApi::get()`](../src/Api/Account/Resource1/FreeMessagesApi.php#L14) |
| Get account balance with free messages | GET | `/account/1/total-balance` | [`Account\Resource1\TotalBalanceApi::get()`](../src/Api/Account/Resource1/TotalBalanceApi.php#L14) |
| Query AI Assistant by ID | POST | `/ai/1/aiassistants/{assistantId}/query` | [`Ai\Resource1\Aiassistants\ByAssistantId\QueryApi::postByAssistantId()`](../src/Api/Ai/Resource1/Aiassistants/ByAssistantId/QueryApi.php#L15) |
| Retrieve Context from AI Assistant | POST | `/ai/1/aiassistants/{assistantId}/retrieve-context` | [`Ai\Resource1\Aiassistants\ByAssistantId\RetrieveContextApi::postByAssistantId()`](../src/Api/Ai/Resource1/Aiassistants/ByAssistantId/RetrieveContextApi.php#L15) |
| Send Apple Events | POST | `/apple-mfb/1/events` | [`AppleMfb\Resource1\EventsApi::post()`](../src/Api/AppleMfb/Resource1/EventsApi.php#L15) |
| Get message logs | GET | `/apple-mfb/1/logs` | [`AppleMfb\Resource1\LogsApi::get()`](../src/Api/AppleMfb/Resource1/LogsApi.php#L15) |
| Send Apple Messages for Business | POST | `/apple-mfb/1/messages` | [`AppleMfb\Resource1\MessagesApi::post()`](../src/Api/AppleMfb/Resource1/MessagesApi.php#L15) |
| Get Apple Messages for Business delivery reports | GET | `/apple-mfb/1/reports` | [`AppleMfb\Resource1\ReportsApi::get()`](../src/Api/AppleMfb/Resource1/ReportsApi.php#L16) |
| Search Audit Logs | GET | `/audit/1/logs` | [`Audit\Resource1\LogsApi::get()`](../src/Api/Audit/Resource1/LogsApi.php#L16) |
| Export Audit Logs | GET | `/audit/1/logs/export` | [`Audit\Resource1\Logs\ExportApi::get()`](../src/Api/Audit/Resource1/Logs/ExportApi.php#L15) |
| Create OAuth2 token | POST | `/auth/1/oauth2/token` | [`Auth\Resource1\Oauth2\TokenApi::post()`](../src/Api/Auth/Resource1/Oauth2/TokenApi.php#L14) |
| Destroy session token | DELETE | `/auth/1/session` | [`Auth\Resource1\SessionApi::delete()`](../src/Api/Auth/Resource1/SessionApi.php#L14) |
| Create session token | POST | `/auth/1/session` | [`Auth\Resource1\SessionApi::post()`](../src/Api/Auth/Resource1/SessionApi.php#L30) |
| Query billing usage data | POST | `/billing/1/usage/query` | [`Billing\Resource1\Usage\QueryApi::post()`](../src/Api/Billing/Resource1/Usage/QueryApi.php#L14) |
| Get status of query billing usage request | GET | `/billing/1/usage/requests/{requestId}` | [`Billing\Resource1\Usage\RequestsApi::getByRequestId()`](../src/Api/Billing/Resource1/Usage/RequestsApi.php#L15) |
| Abort Enrollment Session | DELETE | `/biometrics/1/enrollment/sessions` | [`Biometrics\Resource1\Enrollment\SessionsApi::delete()`](../src/Api/Biometrics/Resource1/Enrollment/SessionsApi.php#L15) |
| Get Enrollment Session | GET | `/biometrics/1/enrollment/sessions` | [`Biometrics\Resource1\Enrollment\SessionsApi::get()`](../src/Api/Biometrics/Resource1/Enrollment/SessionsApi.php#L42) |
| Create Enrollment Session | POST | `/biometrics/1/enrollment/sessions` | [`Biometrics\Resource1\Enrollment\SessionsApi::post()`](../src/Api/Biometrics/Resource1/Enrollment/SessionsApi.php#L71) |
| Abort Extraction Session | DELETE | `/biometrics/1/extraction/sessions` | [`Biometrics\Resource1\Extraction\SessionsApi::delete()`](../src/Api/Biometrics/Resource1/Extraction/SessionsApi.php#L15) |
| Get Extraction Session | GET | `/biometrics/1/extraction/sessions` | [`Biometrics\Resource1\Extraction\SessionsApi::get()`](../src/Api/Biometrics/Resource1/Extraction/SessionsApi.php#L42) |
| Create Extraction Session | POST | `/biometrics/1/extraction/sessions` | [`Biometrics\Resource1\Extraction\SessionsApi::post()`](../src/Api/Biometrics/Resource1/Extraction/SessionsApi.php#L71) |
| Abort KYC Session | DELETE | `/biometrics/1/kyc/sessions` | [`Biometrics\Resource1\Kyc\SessionsApi::delete()`](../src/Api/Biometrics/Resource1/Kyc/SessionsApi.php#L15) |
| Get KYC Session | GET | `/biometrics/1/kyc/sessions` | [`Biometrics\Resource1\Kyc\SessionsApi::get()`](../src/Api/Biometrics/Resource1/Kyc/SessionsApi.php#L42) |
| Create KYC Session | POST | `/biometrics/1/kyc/sessions` | [`Biometrics\Resource1\Kyc\SessionsApi::post()`](../src/Api/Biometrics/Resource1/Kyc/SessionsApi.php#L71) |
| Get Scenarios | GET | `/biometrics/1/scenarios` | [`Biometrics\Resource1\ScenariosApi::get()`](../src/Api/Biometrics/Resource1/ScenariosApi.php#L15) |
| Abort Verification Session | DELETE | `/biometrics/1/verification/sessions` | [`Biometrics\Resource1\Verification\SessionsApi::delete()`](../src/Api/Biometrics/Resource1/Verification/SessionsApi.php#L15) |
| Get Verification Session | GET | `/biometrics/1/verification/sessions` | [`Biometrics\Resource1\Verification\SessionsApi::get()`](../src/Api/Biometrics/Resource1/Verification/SessionsApi.php#L42) |
| Create Verification Session | POST | `/biometrics/1/verification/sessions` | [`Biometrics\Resource1\Verification\SessionsApi::post()`](../src/Api/Biometrics/Resource1/Verification/SessionsApi.php#L71) |
| Start test | POST | `/bots/1/testing/start` | [`Bots\Resource1\Testing\StartApi::post()`](../src/Api/Bots/Resource1/Testing/StartApi.php#L14) |
| Send message | POST | `/bots/1/testing/{testId}/send-message` | [`Bots\Resource1\Testing\ByTestId\SendMessageApi::postByTestId()`](../src/Api/Bots/Resource1/Testing/ByTestId/SendMessageApi.php#L14) |
| Stop test | POST | `/bots/1/testing/{testId}/stop` | [`Bots\Resource1\Testing\ByTestId\StopApi::postByTestId()`](../src/Api/Bots/Resource1/Testing/ByTestId/StopApi.php#L14) |
| Get configurations | GET | `/call-link/1/configs` | [`CallLink\Resource1\ConfigsApi::get()`](../src/Api/CallLink/Resource1/ConfigsApi.php#L16) |
| Create configuration | POST | `/call-link/1/configs` | [`CallLink\Resource1\ConfigsApi::post()`](../src/Api/CallLink/Resource1/ConfigsApi.php#L45) |
| Delete configuration | DELETE | `/call-link/1/configs/{id}` | [`CallLink\Resource1\ConfigsApi::deleteById()`](../src/Api/CallLink/Resource1/ConfigsApi.php#L75) |
| Get configuration | GET | `/call-link/1/configs/{id}` | [`CallLink\Resource1\ConfigsApi::getById()`](../src/Api/CallLink/Resource1/ConfigsApi.php#L104) |
| Partial configuration update | PATCH | `/call-link/1/configs/{id}` | [`CallLink\Resource1\ConfigsApi::patchById()`](../src/Api/CallLink/Resource1/ConfigsApi.php#L133) |
| Update a configuration | PUT | `/call-link/1/configs/{id}` | [`CallLink\Resource1\ConfigsApi::putById()`](../src/Api/CallLink/Resource1/ConfigsApi.php#L165) |
| Get images | GET | `/call-link/1/images` | [`CallLink\Resource1\ImagesApi::get()`](../src/Api/CallLink/Resource1/ImagesApi.php#L16) |
| Upload image | POST | `/call-link/1/images/upload/{type}` | [`CallLink\Resource1\Images\UploadApi::postByType()`](../src/Api/CallLink/Resource1/Images/UploadApi.php#L16) |
| Delete image | DELETE | `/call-link/1/images/{id}` | [`CallLink\Resource1\ImagesApi::deleteById()`](../src/Api/CallLink/Resource1/ImagesApi.php#L45) |
| Get image | GET | `/call-link/1/images/{id}` | [`CallLink\Resource1\ImagesApi::getById()`](../src/Api/CallLink/Resource1/ImagesApi.php#L74) |
| Get call links | GET | `/call-link/1/links` | [`CallLink\Resource1\LinksApi::get()`](../src/Api/CallLink/Resource1/LinksApi.php#L16) |
| Create call link | POST | `/call-link/1/links` | [`CallLink\Resource1\LinksApi::post()`](../src/Api/CallLink/Resource1/LinksApi.php#L45) |
| Delete call link | DELETE | `/call-link/1/links/{id}` | [`CallLink\Resource1\LinksApi::deleteById()`](../src/Api/CallLink/Resource1/LinksApi.php#L75) |
| Get call link | GET | `/call-link/1/links/{id}` | [`CallLink\Resource1\LinksApi::getById()`](../src/Api/CallLink/Resource1/LinksApi.php#L104) |
| Get call link recordings | GET | `/call-link/1/recordings` | [`CallLink\Resource1\RecordingsApi::get()`](../src/Api/CallLink/Resource1/RecordingsApi.php#L18) |
| Download a recording file | GET | `/call-link/1/recordings/files/{fileId}` | [`CallLink\Resource1\Recordings\FilesApi::getByFileId()`](../src/Api/CallLink/Resource1/Recordings/FilesApi.php#L18) |
| Delete call link recording | DELETE | `/call-link/1/recordings/{id}` | [`CallLink\Resource1\RecordingsApi::deleteById()`](../src/Api/CallLink/Resource1/RecordingsApi.php#L47) |
| Get subdomains | GET | `/call-link/1/subdomains` | [`CallLink\Resource1\SubdomainsApi::get()`](../src/Api/CallLink/Resource1/SubdomainsApi.php#L16) |
| Create subdomain | POST | `/call-link/1/subdomains` | [`CallLink\Resource1\SubdomainsApi::post()`](../src/Api/CallLink/Resource1/SubdomainsApi.php#L43) |
| Delete subdomain | DELETE | `/call-link/1/subdomains/{id}` | [`CallLink\Resource1\SubdomainsApi::deleteById()`](../src/Api/CallLink/Resource1/SubdomainsApi.php#L73) |
| Delete by correlation ID | DELETE | `/callrouting/1/recordings` | [`Callrouting\Resource1\RecordingsApi::delete()`](../src/Api/Callrouting/Resource1/RecordingsApi.php#L17) |
| Get recordings | GET | `/callrouting/1/recordings` | [`Callrouting\Resource1\RecordingsApi::get()`](../src/Api/Callrouting/Resource1/RecordingsApi.php#L46) |
| Download recording file | GET | `/callrouting/1/recordings/files/{fileId}` | [`Callrouting\Resource1\Recordings\FilesApi::getByFileId()`](../src/Api/Callrouting/Resource1/Recordings/FilesApi.php#L18) |
| Get call routes | GET | `/callrouting/1/routes` | [`Callrouting\Resource1\RoutesApi::get()`](../src/Api/Callrouting/Resource1/RoutesApi.php#L16) |
| Create a call route | POST | `/callrouting/1/routes` | [`Callrouting\Resource1\RoutesApi::post()`](../src/Api/Callrouting/Resource1/RoutesApi.php#L45) |
| Simulate route selection | POST | `/callrouting/1/routes/simulate` | [`Callrouting\Resource1\Routes\SimulateApi::post()`](../src/Api/Callrouting/Resource1/Routes/SimulateApi.php#L14) |
| Delete a call route | DELETE | `/callrouting/1/routes/{routeId}` | [`Callrouting\Resource1\RoutesApi::deleteByRouteId()`](../src/Api/Callrouting/Resource1/RoutesApi.php#L75) |
| Get a call route | GET | `/callrouting/1/routes/{routeId}` | [`Callrouting\Resource1\RoutesApi::getByRouteId()`](../src/Api/Callrouting/Resource1/RoutesApi.php#L104) |
| Set order on call route | PATCH | `/callrouting/1/routes/{routeId}` | [`Callrouting\Resource1\RoutesApi::patchByRouteId()`](../src/Api/Callrouting/Resource1/RoutesApi.php#L133) |
| Update a call route | PUT | `/callrouting/1/routes/{routeId}` | [`Callrouting\Resource1\RoutesApi::putByRouteId()`](../src/Api/Callrouting/Resource1/RoutesApi.php#L165) |
| Update route status | POST | `/callrouting/1/routes/{routeId}/status` | [`Callrouting\Resource1\Routes\ByRouteId\StatusApi::postByRouteId()`](../src/Api/Callrouting/Resource1/Routes/ByRouteId/StatusApi.php#L15) |
| Create bulk of calls | POST | `/calls/1/bulks` | [`Calls\Resource1\BulksApi::post()`](../src/Api/Calls/Resource1/BulksApi.php#L16) |
| Get bulk status | GET | `/calls/1/bulks/{bulkId}` | [`Calls\Resource1\BulksApi::getByBulkId()`](../src/Api/Calls/Resource1/BulksApi.php#L46) |
| Cancel | POST | `/calls/1/bulks/{bulkId}/cancel` | [`Calls\Resource1\Bulks\ByBulkId\CancelApi::postByBulkId()`](../src/Api/Calls/Resource1/Bulks/ByBulkId/CancelApi.php#L15) |
| Pause | POST | `/calls/1/bulks/{bulkId}/pause` | [`Calls\Resource1\Bulks\ByBulkId\PauseApi::postByBulkId()`](../src/Api/Calls/Resource1/Bulks/ByBulkId/PauseApi.php#L15) |
| Reschedule | POST | `/calls/1/bulks/{bulkId}/reschedule` | [`Calls\Resource1\Bulks\ByBulkId\RescheduleApi::postByBulkId()`](../src/Api/Calls/Resource1/Bulks/ByBulkId/RescheduleApi.php#L15) |
| Resume | POST | `/calls/1/bulks/{bulkId}/resume` | [`Calls\Resource1\Bulks\ByBulkId\ResumeApi::postByBulkId()`](../src/Api/Calls/Resource1/Bulks/ByBulkId/ResumeApi.php#L15) |
| Get calls | GET | `/calls/1/calls` | [`Calls\Resource1\CallsApi::get()`](../src/Api/Calls/Resource1/CallsApi.php#L16) |
| Create call | POST | `/calls/1/calls` | [`Calls\Resource1\CallsApi::post()`](../src/Api/Calls/Resource1/CallsApi.php#L45) |
| Get calls history | GET | `/calls/1/calls/history` | [`Calls\Resource1\Calls\HistoryApi::get()`](../src/Api/Calls/Resource1/Calls/HistoryApi.php#L15) |
| Get call | GET | `/calls/1/calls/{callId}` | [`Calls\Resource1\CallsApi::getByCallId()`](../src/Api/Calls/Resource1/CallsApi.php#L75) |
| Answer | POST | `/calls/1/calls/{callId}/answer` | [`Calls\Resource1\Calls\ByCallId\AnswerApi::postByCallId()`](../src/Api/Calls/Resource1/Calls/ByCallId/AnswerApi.php#L15) |
| Request application transfer | POST | `/calls/1/calls/{callId}/application-transfer` | [`Calls\Resource1\Calls\ByCallId\ApplicationTransferApi::postByCallId()`](../src/Api/Calls/Resource1/Calls/ByCallId/ApplicationTransferApi.php#L15) |
| Accept application transfer | POST | `/calls/1/calls/{callId}/application-transfer/{transferId}/accept` | [`Calls\Resource1\Calls\ByCallId\ApplicationTransfer\ByTransferId\AcceptApi::postByCallIdAndTransferId()`](../src/Api/Calls/Resource1/Calls/ByCallId/ApplicationTransfer/ByTransferId/AcceptApi.php#L15) |
| Reject application transfer | POST | `/calls/1/calls/{callId}/application-transfer/{transferId}/reject` | [`Calls\Resource1\Calls\ByCallId\ApplicationTransfer\ByTransferId\RejectApi::postByCallIdAndTransferId()`](../src/Api/Calls/Resource1/Calls/ByCallId/ApplicationTransfer/ByTransferId/RejectApi.php#L15) |
| Capture DTMF | POST | `/calls/1/calls/{callId}/capture/dtmf` | [`Calls\Resource1\Calls\ByCallId\Capture\DtmfApi::postByCallId()`](../src/Api/Calls/Resource1/Calls/ByCallId/Capture/DtmfApi.php#L15) |
| Capture Speech | POST | `/calls/1/calls/{callId}/capture/speech` | [`Calls\Resource1\Calls\ByCallId\Capture\SpeechApi::postByCallId()`](../src/Api/Calls/Resource1/Calls/ByCallId/Capture/SpeechApi.php#L15) |
| Connect with new call | POST | `/calls/1/calls/{callId}/connect` | [`Calls\Resource1\Calls\ByCallId\ConnectApi::postByCallId()`](../src/Api/Calls/Resource1/Calls/ByCallId/ConnectApi.php#L15) |
| Hangup | POST | `/calls/1/calls/{callId}/hangup` | [`Calls\Resource1\Calls\ByCallId\HangupApi::postByCallId()`](../src/Api/Calls/Resource1/Calls/ByCallId/HangupApi.php#L15) |
| Get call history | GET | `/calls/1/calls/{callId}/history` | [`Calls\Resource1\Calls\ByCallId\HistoryApi::getByCallId()`](../src/Api/Calls/Resource1/Calls/ByCallId/HistoryApi.php#L15) |
| Play file | POST | `/calls/1/calls/{callId}/play` | [`Calls\Resource1\Calls\ByCallId\PlayApi::postByCallId()`](../src/Api/Calls/Resource1/Calls/ByCallId/PlayApi.php#L15) |
| Pre-answer | POST | `/calls/1/calls/{callId}/pre-answer` | [`Calls\Resource1\Calls\ByCallId\PreAnswerApi::postByCallId()`](../src/Api/Calls/Resource1/Calls/ByCallId/PreAnswerApi.php#L15) |
| Say text | POST | `/calls/1/calls/{callId}/say` | [`Calls\Resource1\Calls\ByCallId\SayApi::postByCallId()`](../src/Api/Calls/Resource1/Calls/ByCallId/SayApi.php#L15) |
| Send DTMF | POST | `/calls/1/calls/{callId}/send-dtmf` | [`Calls\Resource1\Calls\ByCallId\SendDtmfApi::postByCallId()`](../src/Api/Calls/Resource1/Calls/ByCallId/SendDtmfApi.php#L15) |
| Send message | POST | `/calls/1/calls/{callId}/send-message` | [`Calls\Resource1\Calls\ByCallId\SendMessageApi::postByCallId()`](../src/Api/Calls/Resource1/Calls/ByCallId/SendMessageApi.php#L15) |
| Send ringing | POST | `/calls/1/calls/{callId}/send-ringing` | [`Calls\Resource1\Calls\ByCallId\SendRingingApi::postByCallId()`](../src/Api/Calls/Resource1/Calls/ByCallId/SendRingingApi.php#L15) |
| Start streaming media | POST | `/calls/1/calls/{callId}/start-media-stream` | [`Calls\Resource1\Calls\ByCallId\StartMediaStreamApi::postByCallId()`](../src/Api/Calls/Resource1/Calls/ByCallId/StartMediaStreamApi.php#L15) |
| Start recording | POST | `/calls/1/calls/{callId}/start-recording` | [`Calls\Resource1\Calls\ByCallId\StartRecordingApi::postByCallId()`](../src/Api/Calls/Resource1/Calls/ByCallId/StartRecordingApi.php#L15) |
| Start transcription | POST | `/calls/1/calls/{callId}/start-transcription` | [`Calls\Resource1\Calls\ByCallId\StartTranscriptionApi::postByCallId()`](../src/Api/Calls/Resource1/Calls/ByCallId/StartTranscriptionApi.php#L15) |
| Stop streaming media | POST | `/calls/1/calls/{callId}/stop-media-stream` | [`Calls\Resource1\Calls\ByCallId\StopMediaStreamApi::postByCallId()`](../src/Api/Calls/Resource1/Calls/ByCallId/StopMediaStreamApi.php#L15) |
| Stop playing file | POST | `/calls/1/calls/{callId}/stop-play` | [`Calls\Resource1\Calls\ByCallId\StopPlayApi::postByCallId()`](../src/Api/Calls/Resource1/Calls/ByCallId/StopPlayApi.php#L15) |
| Stop recording | POST | `/calls/1/calls/{callId}/stop-recording` | [`Calls\Resource1\Calls\ByCallId\StopRecordingApi::postByCallId()`](../src/Api/Calls/Resource1/Calls/ByCallId/StopRecordingApi.php#L15) |
| Stop transcription | POST | `/calls/1/calls/{callId}/stop-transcription` | [`Calls\Resource1\Calls\ByCallId\StopTranscriptionApi::postByCallId()`](../src/Api/Calls/Resource1/Calls/ByCallId/StopTranscriptionApi.php#L15) |
| Get conferences | GET | `/calls/1/conferences` | [`Calls\Resource1\ConferencesApi::get()`](../src/Api/Calls/Resource1/ConferencesApi.php#L16) |
| Create conference | POST | `/calls/1/conferences` | [`Calls\Resource1\ConferencesApi::post()`](../src/Api/Calls/Resource1/ConferencesApi.php#L45) |
| Get conferences history | GET | `/calls/1/conferences/history` | [`Calls\Resource1\Conferences\HistoryApi::get()`](../src/Api/Calls/Resource1/Conferences/HistoryApi.php#L15) |
| Get conference | GET | `/calls/1/conferences/{conferenceId}` | [`Calls\Resource1\ConferencesApi::getByConferenceId()`](../src/Api/Calls/Resource1/ConferencesApi.php#L75) |
| Update all calls | PATCH | `/calls/1/conferences/{conferenceId}` | [`Calls\Resource1\ConferencesApi::patchByConferenceId()`](../src/Api/Calls/Resource1/ConferencesApi.php#L104) |
| Broadcast text | POST | `/calls/1/conferences/{conferenceId}/broadcast-webrtc-text` | [`Calls\Resource1\Conferences\ByConferenceId\BroadcastWebrtcTextApi::postByConferenceId()`](../src/Api/Calls/Resource1/Conferences/ByConferenceId/BroadcastWebrtcTextApi.php#L15) |
| Add new call | POST | `/calls/1/conferences/{conferenceId}/call` | [`Calls\Resource1\Conferences\ByConferenceId\CallApi::postByConferenceId()`](../src/Api/Calls/Resource1/Conferences/ByConferenceId/CallApi.php#L19) |
| Remove call | DELETE | `/calls/1/conferences/{conferenceId}/call/{callId}` | [`Calls\Resource1\Conferences\ByConferenceId\CallApi::deleteByConferenceIdAndCallId()`](../src/Api/Calls/Resource1/Conferences/ByConferenceId/CallApi.php#L51) |
| Update call | PATCH | `/calls/1/conferences/{conferenceId}/call/{callId}` | [`Calls\Resource1\Conferences\ByConferenceId\CallApi::patchByConferenceIdAndCallId()`](../src/Api/Calls/Resource1/Conferences/ByConferenceId/CallApi.php#L80) |
| Add existing call | PUT | `/calls/1/conferences/{conferenceId}/call/{callId}` | [`Calls\Resource1\Conferences\ByConferenceId\CallApi::putByConferenceIdAndCallId()`](../src/Api/Calls/Resource1/Conferences/ByConferenceId/CallApi.php#L112) |
| Hangup conference | POST | `/calls/1/conferences/{conferenceId}/hangup` | [`Calls\Resource1\Conferences\ByConferenceId\HangupApi::postByConferenceId()`](../src/Api/Calls/Resource1/Conferences/ByConferenceId/HangupApi.php#L15) |
| Get conference history | GET | `/calls/1/conferences/{conferenceId}/history` | [`Calls\Resource1\Conferences\ByConferenceId\HistoryApi::getByConferenceId()`](../src/Api/Calls/Resource1/Conferences/ByConferenceId/HistoryApi.php#L15) |
| Play file | POST | `/calls/1/conferences/{conferenceId}/play` | [`Calls\Resource1\Conferences\ByConferenceId\PlayApi::postByConferenceId()`](../src/Api/Calls/Resource1/Conferences/ByConferenceId/PlayApi.php#L15) |
| Say text | POST | `/calls/1/conferences/{conferenceId}/say` | [`Calls\Resource1\Conferences\ByConferenceId\SayApi::postByConferenceId()`](../src/Api/Calls/Resource1/Conferences/ByConferenceId/SayApi.php#L15) |
| Send message | POST | `/calls/1/conferences/{conferenceId}/send-message` | [`Calls\Resource1\Conferences\ByConferenceId\SendMessageApi::postByConferenceId()`](../src/Api/Calls/Resource1/Conferences/ByConferenceId/SendMessageApi.php#L15) |
| Start recording | POST | `/calls/1/conferences/{conferenceId}/start-recording` | [`Calls\Resource1\Conferences\ByConferenceId\StartRecordingApi::postByConferenceId()`](../src/Api/Calls/Resource1/Conferences/ByConferenceId/StartRecordingApi.php#L15) |
| Stop playing file | POST | `/calls/1/conferences/{conferenceId}/stop-play` | [`Calls\Resource1\Conferences\ByConferenceId\StopPlayApi::postByConferenceId()`](../src/Api/Calls/Resource1/Conferences/ByConferenceId/StopPlayApi.php#L15) |
| Stop recording | POST | `/calls/1/conferences/{conferenceId}/stop-recording` | [`Calls\Resource1\Conferences\ByConferenceId\StopRecordingApi::postByConferenceId()`](../src/Api/Calls/Resource1/Conferences/ByConferenceId/StopRecordingApi.php#L15) |
| Get calls configurations | GET | `/calls/1/configurations` | [`Calls\Resource1\ConfigurationsApi::get()`](../src/Api/Calls/Resource1/ConfigurationsApi.php#L19) |
| Create calls configuration | POST | `/calls/1/configurations` | [`Calls\Resource1\ConfigurationsApi::post()`](../src/Api/Calls/Resource1/ConfigurationsApi.php#L48) |
| Delete calls configuration | DELETE | `/calls/1/configurations/{callsConfigurationId}` | [`Calls\Resource1\ConfigurationsApi::deleteByCallsConfigurationId()`](../src/Api/Calls/Resource1/ConfigurationsApi.php#L78) |
| Get calls configuration | GET | `/calls/1/configurations/{callsConfigurationId}` | [`Calls\Resource1\ConfigurationsApi::getByCallsConfigurationId()`](../src/Api/Calls/Resource1/ConfigurationsApi.php#L107) |
| Update calls configuration | PUT | `/calls/1/configurations/{callsConfigurationId}` | [`Calls\Resource1\ConfigurationsApi::putByCallsConfigurationId()`](../src/Api/Calls/Resource1/ConfigurationsApi.php#L136) |
| Connect calls | POST | `/calls/1/connect` | [`Calls\Resource1\ConnectApi::post()`](../src/Api/Calls/Resource1/ConnectApi.php#L14) |
| Get dialogs | GET | `/calls/1/dialogs` | [`Calls\Resource1\DialogsApi::get()`](../src/Api/Calls/Resource1/DialogsApi.php#L16) |
| Create dialog | POST | `/calls/1/dialogs` | [`Calls\Resource1\DialogsApi::post()`](../src/Api/Calls/Resource1/DialogsApi.php#L45) |
| Get dialogs history | GET | `/calls/1/dialogs/history` | [`Calls\Resource1\Dialogs\HistoryApi::get()`](../src/Api/Calls/Resource1/Dialogs/HistoryApi.php#L15) |
| Create dialog with existing calls | POST | `/calls/1/dialogs/parent-call/{parentCallId}/child-call/{childCallId}` | [`Calls\Resource1\Dialogs\ParentCall\ByParentCallId\ChildCallApi::postByParentCallIdAndChildCallId()`](../src/Api/Calls/Resource1/Dialogs/ParentCall/ByParentCallId/ChildCallApi.php#L15) |
| Get dialog | GET | `/calls/1/dialogs/{dialogId}` | [`Calls\Resource1\DialogsApi::getByDialogId()`](../src/Api/Calls/Resource1/DialogsApi.php#L75) |
| Broadcast text | POST | `/calls/1/dialogs/{dialogId}/broadcast-webrtc-text` | [`Calls\Resource1\Dialogs\ByDialogId\BroadcastWebrtcTextApi::postByDialogId()`](../src/Api/Calls/Resource1/Dialogs/ByDialogId/BroadcastWebrtcTextApi.php#L15) |
| Hangup dialog | POST | `/calls/1/dialogs/{dialogId}/hangup` | [`Calls\Resource1\Dialogs\ByDialogId\HangupApi::postByDialogId()`](../src/Api/Calls/Resource1/Dialogs/ByDialogId/HangupApi.php#L15) |
| Get dialog history | GET | `/calls/1/dialogs/{dialogId}/history` | [`Calls\Resource1\Dialogs\ByDialogId\HistoryApi::getByDialogId()`](../src/Api/Calls/Resource1/Dialogs/ByDialogId/HistoryApi.php#L15) |
| Play file | POST | `/calls/1/dialogs/{dialogId}/play` | [`Calls\Resource1\Dialogs\ByDialogId\PlayApi::postByDialogId()`](../src/Api/Calls/Resource1/Dialogs/ByDialogId/PlayApi.php#L15) |
| Say text | POST | `/calls/1/dialogs/{dialogId}/say` | [`Calls\Resource1\Dialogs\ByDialogId\SayApi::postByDialogId()`](../src/Api/Calls/Resource1/Dialogs/ByDialogId/SayApi.php#L15) |
| Send message | POST | `/calls/1/dialogs/{dialogId}/send-message` | [`Calls\Resource1\Dialogs\ByDialogId\SendMessageApi::postByDialogId()`](../src/Api/Calls/Resource1/Dialogs/ByDialogId/SendMessageApi.php#L15) |
| Start recording | POST | `/calls/1/dialogs/{dialogId}/start-recording` | [`Calls\Resource1\Dialogs\ByDialogId\StartRecordingApi::postByDialogId()`](../src/Api/Calls/Resource1/Dialogs/ByDialogId/StartRecordingApi.php#L15) |
| Stop playing file | POST | `/calls/1/dialogs/{dialogId}/stop-play` | [`Calls\Resource1\Dialogs\ByDialogId\StopPlayApi::postByDialogId()`](../src/Api/Calls/Resource1/Dialogs/ByDialogId/StopPlayApi.php#L15) |
| Stop recording | POST | `/calls/1/dialogs/{dialogId}/stop-recording` | [`Calls\Resource1\Dialogs\ByDialogId\StopRecordingApi::postByDialogId()`](../src/Api/Calls/Resource1/Dialogs/ByDialogId/StopRecordingApi.php#L15) |
| Dialog transfer accept | POST | `/calls/1/dialogs/{dialogId}/transfer/accept` | [`Calls\Resource1\Dialogs\ByDialogId\Transfer\AcceptApi::postByDialogId()`](../src/Api/Calls/Resource1/Dialogs/ByDialogId/Transfer/AcceptApi.php#L15) |
| Dialog transfer reject | POST | `/calls/1/dialogs/{dialogId}/transfer/reject` | [`Calls\Resource1\Dialogs\ByDialogId\Transfer\RejectApi::postByDialogId()`](../src/Api/Calls/Resource1/Dialogs/ByDialogId/Transfer/RejectApi.php#L15) |
| Get audio files | GET | `/calls/1/files` | [`Calls\Resource1\FilesApi::get()`](../src/Api/Calls/Resource1/FilesApi.php#L18) |
| Upload audio file | POST | `/calls/1/files` | [`Calls\Resource1\FilesApi::post()`](../src/Api/Calls/Resource1/FilesApi.php#L47) |
| Delete audio file | DELETE | `/calls/1/files/{fileId}` | [`Calls\Resource1\FilesApi::deleteByFileId()`](../src/Api/Calls/Resource1/FilesApi.php#L77) |
| Get audio file | GET | `/calls/1/files/{fileId}` | [`Calls\Resource1\FilesApi::getByFileId()`](../src/Api/Calls/Resource1/FilesApi.php#L106) |
| Get media-stream configs | GET | `/calls/1/media-stream-configs` | [`Calls\Resource1\MediaStreamConfigsApi::get()`](../src/Api/Calls/Resource1/MediaStreamConfigsApi.php#L20) |
| Create a media-stream configuration | POST | `/calls/1/media-stream-configs` | [`Calls\Resource1\MediaStreamConfigsApi::post()`](../src/Api/Calls/Resource1/MediaStreamConfigsApi.php#L49) |
| Delete a media-stream configuration | DELETE | `/calls/1/media-stream-configs/{mediaStreamConfigId}` | [`Calls\Resource1\MediaStreamConfigsApi::deleteByMediaStreamConfigId()`](../src/Api/Calls/Resource1/MediaStreamConfigsApi.php#L79) |
| Get media-stream configuration | GET | `/calls/1/media-stream-configs/{mediaStreamConfigId}` | [`Calls\Resource1\MediaStreamConfigsApi::getByMediaStreamConfigId()`](../src/Api/Calls/Resource1/MediaStreamConfigsApi.php#L108) |
| Update a media-stream configuration | PUT | `/calls/1/media-stream-configs/{mediaStreamConfigId}` | [`Calls\Resource1\MediaStreamConfigsApi::putByMediaStreamConfigId()`](../src/Api/Calls/Resource1/MediaStreamConfigsApi.php#L137) |
| Get calls recordings | GET | `/calls/1/recordings/calls` | [`Calls\Resource1\Recordings\CallsApi::get()`](../src/Api/Calls/Resource1/Recordings/CallsApi.php#L17) |
| Delete call recordings | DELETE | `/calls/1/recordings/calls/{callId}` | [`Calls\Resource1\Recordings\CallsApi::deleteByCallId()`](../src/Api/Calls/Resource1/Recordings/CallsApi.php#L46) |
| Get call recordings | GET | `/calls/1/recordings/calls/{callId}` | [`Calls\Resource1\Recordings\CallsApi::getByCallId()`](../src/Api/Calls/Resource1/Recordings/CallsApi.php#L77) |
| Get conferences recordings | GET | `/calls/1/recordings/conferences` | [`Calls\Resource1\Recordings\ConferencesApi::get()`](../src/Api/Calls/Resource1/Recordings/ConferencesApi.php#L17) |
| Delete conference recordings | DELETE | `/calls/1/recordings/conferences/{conferenceId}` | [`Calls\Resource1\Recordings\ConferencesApi::deleteByConferenceId()`](../src/Api/Calls/Resource1/Recordings/ConferencesApi.php#L46) |
| Get conference recordings | GET | `/calls/1/recordings/conferences/{conferenceId}` | [`Calls\Resource1\Recordings\ConferencesApi::getByConferenceId()`](../src/Api/Calls/Resource1/Recordings/ConferencesApi.php#L77) |
| Compose conference recording on calls | POST | `/calls/1/recordings/conferences/{conferenceId}/compose` | [`Calls\Resource1\Recordings\Conferences\ByConferenceId\ComposeApi::postByConferenceId()`](../src/Api/Calls/Resource1/Recordings/Conferences/ByConferenceId/ComposeApi.php#L16) |
| Get dialogs recordings | GET | `/calls/1/recordings/dialogs` | [`Calls\Resource1\Recordings\DialogsApi::get()`](../src/Api/Calls/Resource1/Recordings/DialogsApi.php#L17) |
| Delete dialog recordings | DELETE | `/calls/1/recordings/dialogs/{dialogId}` | [`Calls\Resource1\Recordings\DialogsApi::deleteByDialogId()`](../src/Api/Calls/Resource1/Recordings/DialogsApi.php#L46) |
| Get dialog recordings | GET | `/calls/1/recordings/dialogs/{dialogId}` | [`Calls\Resource1\Recordings\DialogsApi::getByDialogId()`](../src/Api/Calls/Resource1/Recordings/DialogsApi.php#L77) |
| Compose dialog recording on calls | POST | `/calls/1/recordings/dialogs/{dialogId}/compose` | [`Calls\Resource1\Recordings\Dialogs\ByDialogId\ComposeApi::postByDialogId()`](../src/Api/Calls/Resource1/Recordings/Dialogs/ByDialogId/ComposeApi.php#L16) |
| Delete recording file | DELETE | `/calls/1/recordings/files/{fileId}` | [`Calls\Resource1\Recordings\FilesApi::deleteByFileId()`](../src/Api/Calls/Resource1/Recordings/FilesApi.php#L18) |
| Download recording file | GET | `/calls/1/recordings/files/{fileId}` | [`Calls\Resource1\Recordings\FilesApi::getByFileId()`](../src/Api/Calls/Resource1/Recordings/FilesApi.php#L49) |
| Get SIP trunks | GET | `/calls/1/sip-trunks` | [`Calls\Resource1\SipTrunksApi::get()`](../src/Api/Calls/Resource1/SipTrunksApi.php#L23) |
| Create SIP trunk | POST | `/calls/1/sip-trunks` | [`Calls\Resource1\SipTrunksApi::post()`](../src/Api/Calls/Resource1/SipTrunksApi.php#L52) |
| Get SIP trunk service addresses | GET | `/calls/1/sip-trunks/service-addresses` | [`Calls\Resource1\SipTrunks\ServiceAddressesApi::get()`](../src/Api/Calls/Resource1/SipTrunks/ServiceAddressesApi.php#L18) |
| Create SIP trunk service address | POST | `/calls/1/sip-trunks/service-addresses` | [`Calls\Resource1\SipTrunks\ServiceAddressesApi::post()`](../src/Api/Calls/Resource1/SipTrunks/ServiceAddressesApi.php#L47) |
| Get countries | GET | `/calls/1/sip-trunks/service-addresses/countries` | [`Calls\Resource1\SipTrunks\ServiceAddresses\CountriesApi::get()`](../src/Api/Calls/Resource1/SipTrunks/ServiceAddresses/CountriesApi.php#L15) |
| Get regions | GET | `/calls/1/sip-trunks/service-addresses/countries/regions` | [`Calls\Resource1\SipTrunks\ServiceAddresses\Countries\RegionsApi::get()`](../src/Api/Calls/Resource1/SipTrunks/ServiceAddresses/Countries/RegionsApi.php#L16) |
| Delete SIP trunk service address | DELETE | `/calls/1/sip-trunks/service-addresses/{sipTrunkServiceAddressId}` | [`Calls\Resource1\SipTrunks\ServiceAddressesApi::deleteBySipTrunkServiceAddressId()`](../src/Api/Calls/Resource1/SipTrunks/ServiceAddressesApi.php#L77) |
| Get SIP trunk service address | GET | `/calls/1/sip-trunks/service-addresses/{sipTrunkServiceAddressId}` | [`Calls\Resource1\SipTrunks\ServiceAddressesApi::getBySipTrunkServiceAddressId()`](../src/Api/Calls/Resource1/SipTrunks/ServiceAddressesApi.php#L106) |
| Update SIP trunk service address | PUT | `/calls/1/sip-trunks/service-addresses/{sipTrunkServiceAddressId}` | [`Calls\Resource1\SipTrunks\ServiceAddressesApi::putBySipTrunkServiceAddressId()`](../src/Api/Calls/Resource1/SipTrunks/ServiceAddressesApi.php#L135) |
| Delete SIP trunk | DELETE | `/calls/1/sip-trunks/{sipTrunkId}` | [`Calls\Resource1\SipTrunksApi::deleteBySipTrunkId()`](../src/Api/Calls/Resource1/SipTrunksApi.php#L82) |
| Get SIP trunk | GET | `/calls/1/sip-trunks/{sipTrunkId}` | [`Calls\Resource1\SipTrunksApi::getBySipTrunkId()`](../src/Api/Calls/Resource1/SipTrunksApi.php#L111) |
| Update SIP trunk | PUT | `/calls/1/sip-trunks/{sipTrunkId}` | [`Calls\Resource1\SipTrunksApi::putBySipTrunkId()`](../src/Api/Calls/Resource1/SipTrunksApi.php#L140) |
| Reset SIP trunk credentials | POST | `/calls/1/sip-trunks/{sipTrunkId}/reset-password` | [`Calls\Resource1\SipTrunks\BySipTrunkId\ResetPasswordApi::postBySipTrunkId()`](../src/Api/Calls/Resource1/SipTrunks/BySipTrunkId/ResetPasswordApi.php#L18) |
| Get SIP trunk status | GET | `/calls/1/sip-trunks/{sipTrunkId}/status` | [`Calls\Resource1\SipTrunks\BySipTrunkId\StatusApi::getBySipTrunkId()`](../src/Api/Calls/Resource1/SipTrunks/BySipTrunkId/StatusApi.php#L15) |
| Set SIP trunk status | POST | `/calls/1/sip-trunks/{sipTrunkId}/status` | [`Calls\Resource1\SipTrunks\BySipTrunkId\StatusApi::postBySipTrunkId()`](../src/Api/Calls/Resource1/SipTrunks/BySipTrunkId/StatusApi.php#L44) |
| Delete domain verification | DELETE | `/calls/1/sip-trunks/{sipTrunkId}/txt-records` | [`Calls\Resource1\SipTrunks\BySipTrunkId\TxtRecordsApi::deleteBySipTrunkId()`](../src/Api/Calls/Resource1/SipTrunks/BySipTrunkId/TxtRecordsApi.php#L16) |
| Get verified domains | GET | `/calls/1/sip-trunks/{sipTrunkId}/txt-records` | [`Calls\Resource1\SipTrunks\BySipTrunkId\TxtRecordsApi::getBySipTrunkId()`](../src/Api/Calls/Resource1/SipTrunks/BySipTrunkId/TxtRecordsApi.php#L45) |
| Create domain verification | POST | `/calls/1/sip-trunks/{sipTrunkId}/txt-records` | [`Calls\Resource1\SipTrunks\BySipTrunkId\TxtRecordsApi::postBySipTrunkId()`](../src/Api/Calls/Resource1/SipTrunks/BySipTrunkId/TxtRecordsApi.php#L74) |
| Update domain verification | PUT | `/calls/1/sip-trunks/{sipTrunkId}/txt-records` | [`Calls\Resource1\SipTrunks\BySipTrunkId\TxtRecordsApi::putBySipTrunkId()`](../src/Api/Calls/Resource1/SipTrunks/BySipTrunkId/TxtRecordsApi.php#L106) |
| KYC Match | POST | `/camara/kyc-match/v0.3/match` | [`Camara\KycMatch\V03\MatchModelApi::post()`](../src/Api/Camara/KycMatch/V03/MatchModelApi.php#L16) |
| Device Location Verification | POST | `/camara/location/v0/verify` | [`Camara\Location\V0\VerifyApi::post()`](../src/Api/Camara/Location/V0/VerifyApi.php#L18) |
| Number Recycling Check | POST | `/camara/number-recycling/v0.2/check` | [`Camara\NumberRecycling\V02\CheckApi::post()`](../src/Api/Camara/NumberRecycling/V02/CheckApi.php#L18) |
| Number verify device authorization | GET | `/camara/number-verification/v0/authorize` | [`Camara\NumberVerification\V0\AuthorizeApi::get()`](../src/Api/Camara/NumberVerification/V0/AuthorizeApi.php#L22) |
| Number Verification | POST | `/camara/number-verification/v0/verify` | [`Camara\NumberVerification\V0\VerifyApi::post()`](../src/Api/Camara/NumberVerification/V0/VerifyApi.php#L19) |
| Number Retrieval DCQL Request | POST | `/camara/number-verification/v2/dcql/device-phone-number` | [`Camara\NumberVerification\V2\Dcql\DevicePhoneNumberApi::post()`](../src/Api/Camara/NumberVerification/V2/Dcql/DevicePhoneNumberApi.php#L16) |
| Number verification DCQL Request | POST | `/camara/number-verification/v2/dcql/verify` | [`Camara\NumberVerification\V2\Dcql\VerifyApi::post()`](../src/Api/Camara/NumberVerification/V2/Dcql/VerifyApi.php#L16) |
| Number Retrieval | GET | `/camara/number-verification/v2/device-phone-number` | [`Camara\NumberVerification\V2\DevicePhoneNumberApi::get()`](../src/Api/Camara/NumberVerification/V2/DevicePhoneNumberApi.php#L19) |
| Number Verification | POST | `/camara/number-verification/v2/verify` | [`Camara\NumberVerification\V2\VerifyApi::post()`](../src/Api/Camara/NumberVerification/V2/VerifyApi.php#L19) |
| SIM Swap | POST | `/camara/sim-swap/v0/check` | [`Camara\SimSwap\V0\CheckApi::post()`](../src/Api/Camara/SimSwap/V0/CheckApi.php#L16) |
| Retrieve SIM Swap date | POST | `/camara/sim-swap/v0/retrieve-date` | [`Camara\SimSwap\V0\RetrieveDateApi::post()`](../src/Api/Camara/SimSwap/V0/RetrieveDateApi.php#L16) |
| Get catalogs | GET | `/catalogs/1/catalogs` | [`Catalogs\Resource1\CatalogsApi::get()`](../src/Api/Catalogs/Resource1/CatalogsApi.php#L20) |
| Create catalog | POST | `/catalogs/1/catalogs` | [`Catalogs\Resource1\CatalogsApi::post()`](../src/Api/Catalogs/Resource1/CatalogsApi.php#L53) |
| Get fields | GET | `/catalogs/1/catalogs/{catalogId}/fields` | [`Catalogs\Resource1\Catalogs\ByCatalogId\FieldsApi::getByCatalogId()`](../src/Api/Catalogs/Resource1/Catalogs/ByCatalogId/FieldsApi.php#L19) |
| Create fields | POST | `/catalogs/1/catalogs/{catalogId}/fields` | [`Catalogs\Resource1\Catalogs\ByCatalogId\FieldsApi::postByCatalogId()`](../src/Api/Catalogs/Resource1/Catalogs/ByCatalogId/FieldsApi.php#L52) |
| Delete field | DELETE | `/catalogs/1/catalogs/{catalogId}/fields/{fieldId}` | [`Catalogs\Resource1\Catalogs\ByCatalogId\FieldsApi::deleteByCatalogIdAndFieldId()`](../src/Api/Catalogs/Resource1/Catalogs/ByCatalogId/FieldsApi.php#L88) |
| Get field | GET | `/catalogs/1/catalogs/{catalogId}/fields/{fieldId}` | [`Catalogs\Resource1\Catalogs\ByCatalogId\FieldsApi::getByCatalogIdAndFieldId()`](../src/Api/Catalogs/Resource1/Catalogs/ByCatalogId/FieldsApi.php#L121) |
| Update field | PATCH | `/catalogs/1/catalogs/{catalogId}/fields/{fieldId}` | [`Catalogs\Resource1\Catalogs\ByCatalogId\FieldsApi::patchByCatalogIdAndFieldId()`](../src/Api/Catalogs/Resource1/Catalogs/ByCatalogId/FieldsApi.php#L154) |
| Delete items | DELETE | `/catalogs/1/catalogs/{catalogId}/items` | [`Catalogs\Resource1\Catalogs\ByCatalogId\ItemsApi::deleteByCatalogId()`](../src/Api/Catalogs/Resource1/Catalogs/ByCatalogId/ItemsApi.php#L22) |
| Get items | GET | `/catalogs/1/catalogs/{catalogId}/items` | [`Catalogs\Resource1\Catalogs\ByCatalogId\ItemsApi::getByCatalogId()`](../src/Api/Catalogs/Resource1/Catalogs/ByCatalogId/ItemsApi.php#L57) |
| Update items | PATCH | `/catalogs/1/catalogs/{catalogId}/items` | [`Catalogs\Resource1\Catalogs\ByCatalogId\ItemsApi::patchByCatalogId()`](../src/Api/Catalogs/Resource1/Catalogs/ByCatalogId/ItemsApi.php#L92) |
| Add items | POST | `/catalogs/1/catalogs/{catalogId}/items` | [`Catalogs\Resource1\Catalogs\ByCatalogId\ItemsApi::postByCatalogId()`](../src/Api/Catalogs/Resource1/Catalogs/ByCatalogId/ItemsApi.php#L130) |
| Get item count | GET | `/catalogs/1/catalogs/{catalogId}/items/count` | [`Catalogs\Resource1\Catalogs\ByCatalogId\Items\CountApi::getByCatalogId()`](../src/Api/Catalogs/Resource1/Catalogs/ByCatalogId/Items/CountApi.php#L17) |
| Delete item | DELETE | `/catalogs/1/catalogs/{catalogId}/items/{itemId}` | [`Catalogs\Resource1\Catalogs\ByCatalogId\ItemsApi::deleteByCatalogIdAndItemId()`](../src/Api/Catalogs/Resource1/Catalogs/ByCatalogId/ItemsApi.php#L166) |
| Get item | GET | `/catalogs/1/catalogs/{catalogId}/items/{itemId}` | [`Catalogs\Resource1\Catalogs\ByCatalogId\ItemsApi::getByCatalogIdAndItemId()`](../src/Api/Catalogs/Resource1/Catalogs/ByCatalogId/ItemsApi.php#L199) |
| Update item | PATCH | `/catalogs/1/catalogs/{catalogId}/items/{itemId}` | [`Catalogs\Resource1\Catalogs\ByCatalogId\ItemsApi::patchByCatalogIdAndItemId()`](../src/Api/Catalogs/Resource1/Catalogs/ByCatalogId/ItemsApi.php#L232) |
| Delete catalog | DELETE | `/catalogs/1/catalogs/{id}` | [`Catalogs\Resource1\CatalogsApi::deleteById()`](../src/Api/Catalogs/Resource1/CatalogsApi.php#L87) |
| Get catalog | GET | `/catalogs/1/catalogs/{id}` | [`Catalogs\Resource1\CatalogsApi::getById()`](../src/Api/Catalogs/Resource1/CatalogsApi.php#L120) |
| Update catalog | PATCH | `/catalogs/1/catalogs/{id}` | [`Catalogs\Resource1\CatalogsApi::patchById()`](../src/Api/Catalogs/Resource1/CatalogsApi.php#L153) |
| Update account configuration | PUT | `/ccaas/1/account/configuration` | [`Ccaas\Resource1\Account\ConfigurationApi::put()`](../src/Api/Ccaas/Resource1/Account/ConfigurationApi.php#L14) |
| Get agents | GET | `/ccaas/1/agents` | [`Ccaas\Resource1\AgentsApi::get()`](../src/Api/Ccaas/Resource1/AgentsApi.php#L18) |
| Create agent | POST | `/ccaas/1/agents` | [`Ccaas\Resource1\AgentsApi::post()`](../src/Api/Ccaas/Resource1/AgentsApi.php#L47) |
| Get agent | GET | `/ccaas/1/agents/{agentId}` | [`Ccaas\Resource1\AgentsApi::getByAgentId()`](../src/Api/Ccaas/Resource1/AgentsApi.php#L77) |
| Update agent | PUT | `/ccaas/1/agents/{agentId}` | [`Ccaas\Resource1\AgentsApi::putByAgentId()`](../src/Api/Ccaas/Resource1/AgentsApi.php#L106) |
| Get agent conversations | GET | `/ccaas/1/agents/{agentId}/conversations` | [`Ccaas\Resource1\Agents\ByAgentId\ConversationsApi::getByAgentId()`](../src/Api/Ccaas/Resource1/Agents/ByAgentId/ConversationsApi.php#L16) |
| Set agents heartbeat | PUT | `/ccaas/1/agents/{agentId}/heartbeat` | [`Ccaas\Resource1\Agents\ByAgentId\HeartbeatApi::putByAgentId()`](../src/Api/Ccaas/Resource1/Agents/ByAgentId/HeartbeatApi.php#L15) |
| Add agent to queue | POST | `/ccaas/1/agents/{agentId}/queues` | [`Ccaas\Resource1\Agents\ByAgentId\QueuesApi::postByAgentId()`](../src/Api/Ccaas/Resource1/Agents/ByAgentId/QueuesApi.php#L16) |
| Remove agent from queue | DELETE | `/ccaas/1/agents/{agentId}/queues/{queueId}` | [`Ccaas\Resource1\Agents\ByAgentId\QueuesApi::deleteByAgentIdAndQueueId()`](../src/Api/Ccaas/Resource1/Agents/ByAgentId/QueuesApi.php#L48) |
| Change agents status | PUT | `/ccaas/1/agents/{agentId}/status` | [`Ccaas\Resource1\Agents\ByAgentId\StatusApi::putByAgentId()`](../src/Api/Ccaas/Resource1/Agents/ByAgentId/StatusApi.php#L15) |
| Get Bots | GET | `/ccaas/1/bots` | [`Ccaas\Resource1\BotsApi::get()`](../src/Api/Ccaas/Resource1/BotsApi.php#L16) |
| Create bot | POST | `/ccaas/1/bots` | [`Ccaas\Resource1\BotsApi::post()`](../src/Api/Ccaas/Resource1/BotsApi.php#L45) |
| Delete bot | DELETE | `/ccaas/1/bots/{botId}` | [`Ccaas\Resource1\BotsApi::deleteByBotId()`](../src/Api/Ccaas/Resource1/BotsApi.php#L75) |
| Get bot | GET | `/ccaas/1/bots/{botId}` | [`Ccaas\Resource1\BotsApi::getByBotId()`](../src/Api/Ccaas/Resource1/BotsApi.php#L104) |
| Update bot | PUT | `/ccaas/1/bots/{botId}` | [`Ccaas\Resource1\BotsApi::putByBotId()`](../src/Api/Ccaas/Resource1/BotsApi.php#L133) |
| Get conversations | GET | `/ccaas/1/conversations` | [`Ccaas\Resource1\ConversationsApi::get()`](../src/Api/Ccaas/Resource1/ConversationsApi.php#L18) |
| Create conversation | POST | `/ccaas/1/conversations` | [`Ccaas\Resource1\ConversationsApi::post()`](../src/Api/Ccaas/Resource1/ConversationsApi.php#L47) |
| Get conversation | GET | `/ccaas/1/conversations/{conversationId}` | [`Ccaas\Resource1\ConversationsApi::getByConversationId()`](../src/Api/Ccaas/Resource1/ConversationsApi.php#L77) |
| Patch conversation | PATCH | `/ccaas/1/conversations/{conversationId}` | [`Ccaas\Resource1\ConversationsApi::patchByConversationId()`](../src/Api/Ccaas/Resource1/ConversationsApi.php#L106) |
| Update conversation | PUT | `/ccaas/1/conversations/{conversationId}` | [`Ccaas\Resource1\ConversationsApi::putByConversationId()`](../src/Api/Ccaas/Resource1/ConversationsApi.php#L138) |
| Unassign conversation agent | DELETE | `/ccaas/1/conversations/{conversationId}/assignee` | [`Ccaas\Resource1\Conversations\ByConversationId\AssigneeApi::deleteByConversationId()`](../src/Api/Ccaas/Resource1/Conversations/ByConversationId/AssigneeApi.php#L15) |
| Change conversation assignment | PUT | `/ccaas/1/conversations/{conversationId}/assignee` | [`Ccaas\Resource1\Conversations\ByConversationId\AssigneeApi::putByConversationId()`](../src/Api/Ccaas/Resource1/Conversations/ByConversationId/AssigneeApi.php#L44) |
| Send a conversation event | POST | `/ccaas/1/conversations/{conversationId}/events` | [`Ccaas\Resource1\Conversations\ByConversationId\EventsApi::postByConversationId()`](../src/Api/Ccaas/Resource1/Conversations/ByConversationId/EventsApi.php#L14) |
| Get linked conversations | GET | `/ccaas/1/conversations/{conversationId}/links` | [`Ccaas\Resource1\Conversations\ByConversationId\LinksApi::getByConversationId()`](../src/Api/Ccaas/Resource1/Conversations/ByConversationId/LinksApi.php#L15) |
| Get messages | GET | `/ccaas/1/conversations/{conversationId}/messages` | [`Ccaas\Resource1\Conversations\ByConversationId\MessagesApi::getByConversationId()`](../src/Api/Ccaas/Resource1/Conversations/ByConversationId/MessagesApi.php#L16) |
| Create message | POST | `/ccaas/1/conversations/{conversationId}/messages` | [`Ccaas\Resource1\Conversations\ByConversationId\MessagesApi::postByConversationId()`](../src/Api/Ccaas/Resource1/Conversations/ByConversationId/MessagesApi.php#L47) |
| Delete metadata | DELETE | `/ccaas/1/conversations/{conversationId}/metadata` | [`Ccaas\Resource1\Conversations\ByConversationId\MetadataApi::deleteByConversationId()`](../src/Api/Ccaas/Resource1/Conversations/ByConversationId/MetadataApi.php#L17) |
| Get metadata | GET | `/ccaas/1/conversations/{conversationId}/metadata` | [`Ccaas\Resource1\Conversations\ByConversationId\MetadataApi::getByConversationId()`](../src/Api/Ccaas/Resource1/Conversations/ByConversationId/MetadataApi.php#L46) |
| Patch metadata | PATCH | `/ccaas/1/conversations/{conversationId}/metadata` | [`Ccaas\Resource1\Conversations\ByConversationId\MetadataApi::patchByConversationId()`](../src/Api/Ccaas/Resource1/Conversations/ByConversationId/MetadataApi.php#L75) |
| Put metadata | PUT | `/ccaas/1/conversations/{conversationId}/metadata` | [`Ccaas\Resource1\Conversations\ByConversationId\MetadataApi::putByConversationId()`](../src/Api/Ccaas/Resource1/Conversations/ByConversationId/MetadataApi.php#L110) |
| Get notes | GET | `/ccaas/1/conversations/{conversationId}/notes` | [`Ccaas\Resource1\Conversations\ByConversationId\NotesApi::getByConversationId()`](../src/Api/Ccaas/Resource1/Conversations/ByConversationId/NotesApi.php#L17) |
| Create note | POST | `/ccaas/1/conversations/{conversationId}/notes` | [`Ccaas\Resource1\Conversations\ByConversationId\NotesApi::postByConversationId()`](../src/Api/Ccaas/Resource1/Conversations/ByConversationId/NotesApi.php#L48) |
| Get note | GET | `/ccaas/1/conversations/{conversationId}/notes/{noteId}` | [`Ccaas\Resource1\Conversations\ByConversationId\NotesApi::getByConversationIdAndNoteId()`](../src/Api/Ccaas/Resource1/Conversations/ByConversationId/NotesApi.php#L80) |
| Get related comments | GET | `/ccaas/1/conversations/{conversationId}/related-comments` | [`Ccaas\Resource1\Conversations\ByConversationId\RelatedCommentsApi::getByConversationId()`](../src/Api/Ccaas/Resource1/Conversations/ByConversationId/RelatedCommentsApi.php#L15) |
| Route conversation | POST | `/ccaas/1/conversations/{conversationId}/route` | [`Ccaas\Resource1\Conversations\ByConversationId\RouteApi::postByConversationId()`](../src/Api/Ccaas/Resource1/Conversations/ByConversationId/RouteApi.php#L15) |
| Simulate routing result for conversation | GET | `/ccaas/1/conversations/{conversationId}/simulate-routing` | [`Ccaas\Resource1\Conversations\ByConversationId\SimulateRoutingApi::getByConversationId()`](../src/Api/Ccaas/Resource1/Conversations/ByConversationId/SimulateRoutingApi.php#L15) |
| Add tag to conversation | POST | `/ccaas/1/conversations/{conversationId}/tags` | [`Ccaas\Resource1\Conversations\ByConversationId\TagsApi::postByConversationId()`](../src/Api/Ccaas/Resource1/Conversations/ByConversationId/TagsApi.php#L16) |
| Remove tag from conversation | DELETE | `/ccaas/1/conversations/{conversationId}/tags/{tagName}` | [`Ccaas\Resource1\Conversations\ByConversationId\TagsApi::deleteByConversationIdAndTagName()`](../src/Api/Ccaas/Resource1/Conversations/ByConversationId/TagsApi.php#L48) |
| Get queues | GET | `/ccaas/1/queues` | [`Ccaas\Resource1\QueuesApi::get()`](../src/Api/Ccaas/Resource1/QueuesApi.php#L18) |
| Create queue | POST | `/ccaas/1/queues` | [`Ccaas\Resource1\QueuesApi::post()`](../src/Api/Ccaas/Resource1/QueuesApi.php#L47) |
| Delete queue | DELETE | `/ccaas/1/queues/{queueId}` | [`Ccaas\Resource1\QueuesApi::deleteByQueueId()`](../src/Api/Ccaas/Resource1/QueuesApi.php#L77) |
| Update queue | PUT | `/ccaas/1/queues/{queueId}` | [`Ccaas\Resource1\QueuesApi::putByQueueId()`](../src/Api/Ccaas/Resource1/QueuesApi.php#L106) |
| Delete routing | DELETE | `/ccaas/1/routing` | [`Ccaas\Resource1\RoutingApi::delete()`](../src/Api/Ccaas/Resource1/RoutingApi.php#L16) |
| Get routing | GET | `/ccaas/1/routing` | [`Ccaas\Resource1\RoutingApi::get()`](../src/Api/Ccaas/Resource1/RoutingApi.php#L43) |
| Create routing | PUT | `/ccaas/1/routing` | [`Ccaas\Resource1\RoutingApi::put()`](../src/Api/Ccaas/Resource1/RoutingApi.php#L72) |
| Get tags | GET | `/ccaas/1/tags` | [`Ccaas\Resource1\TagsApi::get()`](../src/Api/Ccaas/Resource1/TagsApi.php#L16) |
| Create tag | POST | `/ccaas/1/tags` | [`Ccaas\Resource1\TagsApi::post()`](../src/Api/Ccaas/Resource1/TagsApi.php#L45) |
| Delete tag | DELETE | `/ccaas/1/tags/{tagName}` | [`Ccaas\Resource1\TagsApi::deleteByTagName()`](../src/Api/Ccaas/Resource1/TagsApi.php#L75) |
| Get templates | GET | `/ccaas/1/templates` | [`Ccaas\Resource1\TemplatesApi::get()`](../src/Api/Ccaas/Resource1/TemplatesApi.php#L16) |
| Get template | GET | `/ccaas/1/templates/{templateId}` | [`Ccaas\Resource1\TemplatesApi::getByTemplateId()`](../src/Api/Ccaas/Resource1/TemplatesApi.php#L45) |
| Create web form | POST | `/ccaas/1/web-forms` | [`Ccaas\Resource1\WebFormsApi::post()`](../src/Api/Ccaas/Resource1/WebFormsApi.php#L15) |
| Delete web form | DELETE | `/ccaas/1/web-forms/{id}` | [`Ccaas\Resource1\WebFormsApi::deleteById()`](../src/Api/Ccaas/Resource1/WebFormsApi.php#L45) |
| Get web form | GET | `/ccaas/1/web-forms/{id}` | [`Ccaas\Resource1\WebFormsApi::getById()`](../src/Api/Ccaas/Resource1/WebFormsApi.php#L72) |
| Patch web form | PATCH | `/ccaas/1/web-forms/{id}` | [`Ccaas\Resource1\WebFormsApi::patchById()`](../src/Api/Ccaas/Resource1/WebFormsApi.php#L101) |
| Update web form | PUT | `/ccaas/1/web-forms/{id}` | [`Ccaas\Resource1\WebFormsApi::putById()`](../src/Api/Ccaas/Resource1/WebFormsApi.php#L133) |
| Submit web form data | POST | `/ccaas/1/web-forms/{id}/submissions` | [`Ccaas\Resource1\WebForms\ById\SubmissionsApi::postById()`](../src/Api/Ccaas/Resource1/WebForms/ById/SubmissionsApi.php#L15) |
| Get filtered working hours | GET | `/ccaas/1/working-hours` | [`Ccaas\Resource1\WorkingHoursApi::get()`](../src/Api/Ccaas/Resource1/WorkingHoursApi.php#L18) |
| Create working hours | POST | `/ccaas/1/working-hours` | [`Ccaas\Resource1\WorkingHoursApi::post()`](../src/Api/Ccaas/Resource1/WorkingHoursApi.php#L47) |
| Delete working hours | DELETE | `/ccaas/1/working-hours/{id}` | [`Ccaas\Resource1\WorkingHoursApi::deleteById()`](../src/Api/Ccaas/Resource1/WorkingHoursApi.php#L77) |
| Get working hours | GET | `/ccaas/1/working-hours/{id}` | [`Ccaas\Resource1\WorkingHoursApi::getById()`](../src/Api/Ccaas/Resource1/WorkingHoursApi.php#L106) |
| Patch working hours | PATCH | `/ccaas/1/working-hours/{id}` | [`Ccaas\Resource1\WorkingHoursApi::patchById()`](../src/Api/Ccaas/Resource1/WorkingHoursApi.php#L135) |
| Update working hours | PUT | `/ccaas/1/working-hours/{id}` | [`Ccaas\Resource1\WorkingHoursApi::putById()`](../src/Api/Ccaas/Resource1/WorkingHoursApi.php#L167) |
| Get working hours status | GET | `/ccaas/1/working-hours/{id}/status` | [`Ccaas\Resource1\WorkingHours\ById\StatusApi::getById()`](../src/Api/Ccaas/Resource1/WorkingHours/ById/StatusApi.php#L15) |
| Create working hours holiday | POST | `/ccaas/1/working-hours/{workingHoursId}/holiday` | [`Ccaas\Resource1\WorkingHours\ByWorkingHoursId\HolidayApi::postByWorkingHoursId()`](../src/Api/Ccaas/Resource1/WorkingHours/ByWorkingHoursId/HolidayApi.php#L16) |
| Remove working hours holiday | DELETE | `/ccaas/1/working-hours/{workingHoursId}/holiday/{id}` | [`Ccaas\Resource1\WorkingHours\ByWorkingHoursId\HolidayApi::deleteByWorkingHoursIdAndId()`](../src/Api/Ccaas/Resource1/WorkingHours/ByWorkingHoursId/HolidayApi.php#L48) |
| Get fields | GET | `/ccaas/2/conversation-forms/fields` | [`Ccaas\Resource2\ConversationForms\FieldsApi::get()`](../src/Api/Ccaas/Resource2/ConversationForms/FieldsApi.php#L19) |
| Create field | POST | `/ccaas/2/conversation-forms/fields` | [`Ccaas\Resource2\ConversationForms\FieldsApi::post()`](../src/Api/Ccaas/Resource2/ConversationForms/FieldsApi.php#L48) |
| Delete field | DELETE | `/ccaas/2/conversation-forms/fields/{id}` | [`Ccaas\Resource2\ConversationForms\FieldsApi::deleteById()`](../src/Api/Ccaas/Resource2/ConversationForms/FieldsApi.php#L78) |
| Get field | GET | `/ccaas/2/conversation-forms/fields/{id}` | [`Ccaas\Resource2\ConversationForms\FieldsApi::getById()`](../src/Api/Ccaas/Resource2/ConversationForms/FieldsApi.php#L107) |
| Update field | PUT | `/ccaas/2/conversation-forms/fields/{id}` | [`Ccaas\Resource2\ConversationForms\FieldsApi::putById()`](../src/Api/Ccaas/Resource2/ConversationForms/FieldsApi.php#L136) |
| Get conversation forms | GET | `/ccaas/2/conversation-forms/forms` | [`Ccaas\Resource2\ConversationForms\FormsApi::get()`](../src/Api/Ccaas/Resource2/ConversationForms/FormsApi.php#L18) |
| Create conversation form | POST | `/ccaas/2/conversation-forms/forms` | [`Ccaas\Resource2\ConversationForms\FormsApi::post()`](../src/Api/Ccaas/Resource2/ConversationForms/FormsApi.php#L47) |
| Delete conversation form | DELETE | `/ccaas/2/conversation-forms/forms/{id}` | [`Ccaas\Resource2\ConversationForms\FormsApi::deleteById()`](../src/Api/Ccaas/Resource2/ConversationForms/FormsApi.php#L77) |
| Get conversation form | GET | `/ccaas/2/conversation-forms/forms/{id}` | [`Ccaas\Resource2\ConversationForms\FormsApi::getById()`](../src/Api/Ccaas/Resource2/ConversationForms/FormsApi.php#L106) |
| Update conversation form | PUT | `/ccaas/2/conversation-forms/forms/{id}` | [`Ccaas\Resource2\ConversationForms\FormsApi::putById()`](../src/Api/Ccaas/Resource2/ConversationForms/FormsApi.php#L135) |
| Get triggers | GET | `/ccaas/2/conversation-forms/triggers` | [`Ccaas\Resource2\ConversationForms\TriggersApi::get()`](../src/Api/Ccaas/Resource2/ConversationForms/TriggersApi.php#L19) |
| Create trigger | POST | `/ccaas/2/conversation-forms/triggers` | [`Ccaas\Resource2\ConversationForms\TriggersApi::post()`](../src/Api/Ccaas/Resource2/ConversationForms/TriggersApi.php#L48) |
| Delete trigger | DELETE | `/ccaas/2/conversation-forms/triggers/{id}` | [`Ccaas\Resource2\ConversationForms\TriggersApi::deleteById()`](../src/Api/Ccaas/Resource2/ConversationForms/TriggersApi.php#L78) |
| Get trigger | GET | `/ccaas/2/conversation-forms/triggers/{id}` | [`Ccaas\Resource2\ConversationForms\TriggersApi::getById()`](../src/Api/Ccaas/Resource2/ConversationForms/TriggersApi.php#L107) |
| Patch trigger | PATCH | `/ccaas/2/conversation-forms/triggers/{id}` | [`Ccaas\Resource2\ConversationForms\TriggersApi::patchById()`](../src/Api/Ccaas/Resource2/ConversationForms/TriggersApi.php#L136) |
| Update trigger | PUT | `/ccaas/2/conversation-forms/triggers/{id}` | [`Ccaas\Resource2\ConversationForms\TriggersApi::putById()`](../src/Api/Ccaas/Resource2/ConversationForms/TriggersApi.php#L168) |
| Get dispositions | GET | `/ccaas/2/conversations/{conversationId}/form` | [`Ccaas\Resource2\Conversations\ByConversationId\FormApi::getByConversationId()`](../src/Api/Ccaas/Resource2/Conversations/ByConversationId/FormApi.php#L17) |
| Update or insert dispositions | PUT | `/ccaas/2/conversations/{conversationId}/form` | [`Ccaas\Resource2\Conversations\ByConversationId\FormApi::putByConversationId()`](../src/Api/Ccaas/Resource2/Conversations/ByConversationId/FormApi.php#L48) |
| Assign form to conversation | POST | `/ccaas/2/conversations/{conversationId}/form/assign` | [`Ccaas\Resource2\Conversations\ByConversationId\Form\AssignApi::postByConversationId()`](../src/Api/Ccaas/Resource2/Conversations/ByConversationId/Form/AssignApi.php#L16) |
| Un-assign form from conversation | POST | `/ccaas/2/conversations/{conversationId}/form/unassign` | [`Ccaas\Resource2\Conversations\ByConversationId\Form\UnassignApi::postByConversationId()`](../src/Api/Ccaas/Resource2/Conversations/ByConversationId/Form/UnassignApi.php#L15) |
| Delete disposition | DELETE | `/ccaas/2/conversations/{conversationId}/form/{id}` | [`Ccaas\Resource2\Conversations\ByConversationId\FormApi::deleteByConversationIdAndId()`](../src/Api/Ccaas/Resource2/Conversations/ByConversationId/FormApi.php#L80) |
| Get account recording configuration | GET | `/ccaas/voice/2/account-recording-config` | [`Ccaas\Voice\Resource2\AccountRecordingConfigApi::get()`](../src/Api/Ccaas/Voice/Resource2/AccountRecordingConfigApi.php#L15) |
| Create account recording configuration | POST | `/ccaas/voice/2/account-recording-config` | [`Ccaas\Voice\Resource2\AccountRecordingConfigApi::post()`](../src/Api/Ccaas/Voice/Resource2/AccountRecordingConfigApi.php#L42) |
| Update account recording configuration | PUT | `/ccaas/voice/2/account-recording-config` | [`Ccaas\Voice\Resource2\AccountRecordingConfigApi::put()`](../src/Api/Ccaas/Voice/Resource2/AccountRecordingConfigApi.php#L72) |
| Get account wrap up configuration | GET | `/ccaas/voice/2/account-wrap-up-config` | [`Ccaas\Voice\Resource2\AccountWrapUpConfigApi::get()`](../src/Api/Ccaas/Voice/Resource2/AccountWrapUpConfigApi.php#L15) |
| Update account wrap up configuration | PUT | `/ccaas/voice/2/account-wrap-up-config` | [`Ccaas\Voice\Resource2\AccountWrapUpConfigApi::put()`](../src/Api/Ccaas/Voice/Resource2/AccountWrapUpConfigApi.php#L42) |
| Get agent recording configurations | GET | `/ccaas/voice/2/agent-recording-configs` | [`Ccaas\Voice\Resource2\AgentRecordingConfigsApi::get()`](../src/Api/Ccaas/Voice/Resource2/AgentRecordingConfigsApi.php#L17) |
| Get agent recording configuration | GET | `/ccaas/voice/2/agent-recording-configs/{agentId}` | [`Ccaas\Voice\Resource2\AgentRecordingConfigsApi::getByAgentId()`](../src/Api/Ccaas/Voice/Resource2/AgentRecordingConfigsApi.php#L46) |
| Create agent recording configuration | POST | `/ccaas/voice/2/agent-recording-configs/{agentId}` | [`Ccaas\Voice\Resource2\AgentRecordingConfigsApi::postByAgentId()`](../src/Api/Ccaas/Voice/Resource2/AgentRecordingConfigsApi.php#L75) |
| Update agent recording configuration | PUT | `/ccaas/voice/2/agent-recording-configs/{agentId}` | [`Ccaas\Voice\Resource2\AgentRecordingConfigsApi::putByAgentId()`](../src/Api/Ccaas/Voice/Resource2/AgentRecordingConfigsApi.php#L107) |
| Add agent wrap up time | PATCH | `/ccaas/voice/2/agent/{agentId}/wrap-up-time/add/{seconds}` | [`Ccaas\Voice\Resource2\Agent\ByAgentId\WrapUpTime\AddApi::patchByAgentIdAndSeconds()`](../src/Api/Ccaas/Voice/Resource2/Agent/ByAgentId/WrapUpTime/AddApi.php#L16) |
| Clear agent wrap up time | PATCH | `/ccaas/voice/2/agent/{agentId}/wrap-up-time/clear` | [`Ccaas\Voice\Resource2\Agent\ByAgentId\WrapUpTime\ClearApi::patchByAgentId()`](../src/Api/Ccaas/Voice/Resource2/Agent/ByAgentId/WrapUpTime/ClearApi.php#L16) |
| Delete away audio message | DELETE | `/ccaas/voice/2/away-audio-message/{workingHoursConfigId}` | [`Ccaas\Voice\Resource2\AwayAudioMessageApi::deleteByWorkingHoursConfigId()`](../src/Api/Ccaas/Voice/Resource2/AwayAudioMessageApi.php#L16) |
| Get away audio message | GET | `/ccaas/voice/2/away-audio-message/{workingHoursConfigId}` | [`Ccaas\Voice\Resource2\AwayAudioMessageApi::getByWorkingHoursConfigId()`](../src/Api/Ccaas/Voice/Resource2/AwayAudioMessageApi.php#L45) |
| Remove custom call timeout | DELETE | `/ccaas/voice/2/call-timeouts` | [`Ccaas\Voice\Resource2\CallTimeoutsApi::delete()`](../src/Api/Ccaas/Voice/Resource2/CallTimeoutsApi.php#L15) |
| Get call timeout | GET | `/ccaas/voice/2/call-timeouts` | [`Ccaas\Voice\Resource2\CallTimeoutsApi::get()`](../src/Api/Ccaas/Voice/Resource2/CallTimeoutsApi.php#L42) |
| Update call timeout | PUT | `/ccaas/voice/2/call-timeouts` | [`Ccaas\Voice\Resource2\CallTimeoutsApi::put()`](../src/Api/Ccaas/Voice/Resource2/CallTimeoutsApi.php#L69) |
| Transfer call to another agent | PATCH | `/ccaas/voice/2/conversation/{conversationId}/transfer/agent` | [`Ccaas\Voice\Resource2\Conversation\ByConversationId\Transfer\AgentApi::patchByConversationId()`](../src/Api/Ccaas/Voice/Resource2/Conversation/ByConversationId/Transfer/AgentApi.php#L16) |
| Transfer call to external number | PATCH | `/ccaas/voice/2/conversation/{conversationId}/transfer/external-number` | [`Ccaas\Voice\Resource2\Conversation\ByConversationId\Transfer\ExternalNumberApi::patchByConversationId()`](../src/Api/Ccaas/Voice/Resource2/Conversation/ByConversationId/Transfer/ExternalNumberApi.php#L16) |
| Transfer call to another queue | PATCH | `/ccaas/voice/2/conversation/{conversationId}/transfer/queue` | [`Ccaas\Voice\Resource2\Conversation\ByConversationId\Transfer\QueueApi::patchByConversationId()`](../src/Api/Ccaas/Voice/Resource2/Conversation/ByConversationId/Transfer/QueueApi.php#L16) |
| Get hold configurations | GET | `/ccaas/voice/2/hold-configs-per-queue` | [`Ccaas\Voice\Resource2\HoldConfigsPerQueueApi::get()`](../src/Api/Ccaas/Voice/Resource2/HoldConfigsPerQueueApi.php#L17) |
| Create hold configuration | POST | `/ccaas/voice/2/hold-configs-per-queue` | [`Ccaas\Voice\Resource2\HoldConfigsPerQueueApi::post()`](../src/Api/Ccaas/Voice/Resource2/HoldConfigsPerQueueApi.php#L46) |
| Delete hold configuration | DELETE | `/ccaas/voice/2/hold-configs-per-queue/{id}` | [`Ccaas\Voice\Resource2\HoldConfigsPerQueueApi::deleteById()`](../src/Api/Ccaas/Voice/Resource2/HoldConfigsPerQueueApi.php#L76) |
| Get hold configuration | GET | `/ccaas/voice/2/hold-configs-per-queue/{id}` | [`Ccaas\Voice\Resource2\HoldConfigsPerQueueApi::getById()`](../src/Api/Ccaas/Voice/Resource2/HoldConfigsPerQueueApi.php#L105) |
| Update hold configuration | PUT | `/ccaas/voice/2/hold-configs-per-queue/{id}` | [`Ccaas\Voice\Resource2\HoldConfigsPerQueueApi::putById()`](../src/Api/Ccaas/Voice/Resource2/HoldConfigsPerQueueApi.php#L134) |
| Create outbound call conversation | POST | `/ccaas/voice/2/outbound-call-conversation` | [`Ccaas\Voice\Resource2\OutboundCallConversationApi::post()`](../src/Api/Ccaas/Voice/Resource2/OutboundCallConversationApi.php#L15) |
| Download call recording | GET | `/ccaas/voice/2/recording/download/{recordingId}` | [`Ccaas\Voice\Resource2\Recording\DownloadApi::getByRecordingId()`](../src/Api/Ccaas/Voice/Resource2/Recording/DownloadApi.php#L18) |
| Get recording metadata | GET | `/ccaas/voice/2/recording/metadata` | [`Ccaas\Voice\Resource2\Recording\MetadataApi::get()`](../src/Api/Ccaas/Voice/Resource2/Recording/MetadataApi.php#L16) |
| Get transfer to external number configuration | GET | `/ccaas/voice/2/transfer-configs/external-number` | [`Ccaas\Voice\Resource2\TransferConfigs\ExternalNumberApi::get()`](../src/Api/Ccaas/Voice/Resource2/TransferConfigs/ExternalNumberApi.php#L15) |
| Update transfer to external number configuration | PUT | `/ccaas/voice/2/transfer-configs/external-number` | [`Ccaas\Voice\Resource2\TransferConfigs\ExternalNumberApi::put()`](../src/Api/Ccaas/Voice/Resource2/TransferConfigs/ExternalNumberApi.php#L42) |
| Get transfer strategy | GET | `/ccaas/voice/2/transfer-configs/transfer-strategy` | [`Ccaas\Voice\Resource2\TransferConfigs\TransferStrategyApi::get()`](../src/Api/Ccaas/Voice/Resource2/TransferConfigs/TransferStrategyApi.php#L15) |
| Update transfer strategy | PUT | `/ccaas/voice/2/transfer-configs/transfer-strategy` | [`Ccaas\Voice\Resource2\TransferConfigs\TransferStrategyApi::put()`](../src/Api/Ccaas/Voice/Resource2/TransferConfigs/TransferStrategyApi.php#L42) |
| Fetch queues eligible as transfer destination | GET | `/ccaas/voice/2/transfer/queues` | [`Ccaas\Voice\Resource2\Transfer\QueuesApi::get()`](../src/Api/Ccaas/Voice/Resource2/Transfer/QueuesApi.php#L16) |
| Get supported TTS placeholders for purpose | GET | `/ccaas/voice/2/tts/options/placeholders/{ttsPurpose}` | [`Ccaas\Voice\Resource2\Tts\Options\PlaceholdersApi::getByTtsPurpose()`](../src/Api/Ccaas/Voice/Resource2/Tts/Options/PlaceholdersApi.php#L16) |
| Get all waiting strategies | GET | `/ccaas/voice/2/waiting-strategies` | [`Ccaas\Voice\Resource2\WaitingStrategiesApi::get()`](../src/Api/Ccaas/Voice/Resource2/WaitingStrategiesApi.php#L17) |
| Create waiting strategy | POST | `/ccaas/voice/2/waiting-strategies` | [`Ccaas\Voice\Resource2\WaitingStrategiesApi::post()`](../src/Api/Ccaas/Voice/Resource2/WaitingStrategiesApi.php#L46) |
| Delete waiting strategy | DELETE | `/ccaas/voice/2/waiting-strategies/{id}` | [`Ccaas\Voice\Resource2\WaitingStrategiesApi::deleteById()`](../src/Api/Ccaas/Voice/Resource2/WaitingStrategiesApi.php#L76) |
| Get waiting strategy | GET | `/ccaas/voice/2/waiting-strategies/{id}` | [`Ccaas\Voice\Resource2\WaitingStrategiesApi::getById()`](../src/Api/Ccaas/Voice/Resource2/WaitingStrategiesApi.php#L105) |
| Update waiting strategy | PUT | `/ccaas/voice/2/waiting-strategies/{id}` | [`Ccaas\Voice\Resource2\WaitingStrategiesApi::putById()`](../src/Api/Ccaas/Voice/Resource2/WaitingStrategiesApi.php#L134) |
| Put client on hold | PATCH | `/ccaas/voice/2/{conversationId}/hold` | [`Ccaas\Voice\Resource2\ByConversationId\HoldApi::patchByConversationId()`](../src/Api/Ccaas/Voice/Resource2/ByConversationId/HoldApi.php#L16) |
| Put client off hold | PATCH | `/ccaas/voice/2/{conversationId}/unhold` | [`Ccaas\Voice\Resource2\ByConversationId\UnholdApi::patchByConversationId()`](../src/Api/Ccaas/Voice/Resource2/ByConversationId/UnholdApi.php#L16) |
| Get agent configuration | GET | `/ccca/1/agent-configs/{agentId}` | [`Ccca\Resource1\AgentConfigsApi::getByAgentId()`](../src/Api/Ccca/Resource1/AgentConfigsApi.php#L15) |
| Update agent wrap up configuration | PUT | `/ccca/1/agent-configs/{agentId}/wrap-up` | [`Ccca\Resource1\AgentConfigs\ByAgentId\WrapUpApi::putByAgentId()`](../src/Api/Ccca/Resource1/AgentConfigs/ByAgentId/WrapUpApi.php#L17) |
| Remove person from flow | DELETE | `/communication/1/flows/{campaignId}/participants` | [`Communication\Resource1\Flows\ByCampaignId\ParticipantsApi::deleteByCampaignId()`](../src/Api/Communication/Resource1/Flows/ByCampaignId/ParticipantsApi.php#L15) |
| Add Person to Flow | POST | `/communication/1/flows/{campaignId}/participants` | [`Communication\Resource1\Flows\ByCampaignId\ParticipantsApi::postByCampaignId()`](../src/Api/Communication/Resource1/Flows/ByCampaignId/ParticipantsApi.php#L44) |
| Delete fact definitions | DELETE | `/context/1/facts` | [`Context\Resource1\FactsApi::delete()`](../src/Api/Context/Resource1/FactsApi.php#L18) |
| Get fact definitions | GET | `/context/1/facts` | [`Context\Resource1\FactsApi::get()`](../src/Api/Context/Resource1/FactsApi.php#L46) |
| Create fact definition | POST | `/context/1/facts` | [`Context\Resource1\FactsApi::post()`](../src/Api/Context/Resource1/FactsApi.php#L75) |
| Delete all fact definitions | DELETE | `/context/1/facts/all` | [`Context\Resource1\Facts\AllApi::delete()`](../src/Api/Context/Resource1/Facts/AllApi.php#L13) |
| Get fact definition | GET | `/context/1/facts/{id}` | [`Context\Resource1\FactsApi::getById()`](../src/Api/Context/Resource1/FactsApi.php#L105) |
| Update fact definition | PUT | `/context/1/facts/{id}` | [`Context\Resource1\FactsApi::putById()`](../src/Api/Context/Resource1/FactsApi.php#L134) |
| Get interaction memory | GET | `/context/1/memories/interaction/{interactionId}` | [`Context\Resource1\Memories\InteractionApi::getByInteractionId()`](../src/Api/Context/Resource1/Memories/InteractionApi.php#L15) |
| Get person interaction memories | GET | `/context/1/memories/person/{personId}` | [`Context\Resource1\Memories\PersonApi::getByPersonId()`](../src/Api/Context/Resource1/Memories/PersonApi.php#L16) |
| Search person interaction memories | POST | `/context/1/memories/search` | [`Context\Resource1\Memories\SearchApi::post()`](../src/Api/Context/Resource1/Memories/SearchApi.php#L14) |
| Get latest person summary | GET | `/context/1/summary/person/{personId}` | [`Context\Resource1\Summary\PersonApi::getByPersonId()`](../src/Api/Context/Resource1/Summary/PersonApi.php#L15) |
| Confirm conversion | POST | `/ct/1/log/end/{messageId}` | [`Ct\Resource1\Log\EndApi::postByMessageId()`](../src/Api/Ct/Resource1/Log/EndApi.php#L17) |
| Get scheduled bulks | GET | `/email/1/bulks` | [`Email\Resource1\BulksApi::get()`](../src/Api/Email/Resource1/BulksApi.php#L15) |
| Reschedule messages | PUT | `/email/1/bulks` | [`Email\Resource1\BulksApi::put()`](../src/Api/Email/Resource1/BulksApi.php#L44) |
| Get scheduled bulk statuses | GET | `/email/1/bulks/status` | [`Email\Resource1\Bulks\StatusApi::get()`](../src/Api/Email/Resource1/Bulks/StatusApi.php#L16) |
| Update scheduled message statuses | PUT | `/email/1/bulks/status` | [`Email\Resource1\Bulks\StatusApi::put()`](../src/Api/Email/Resource1/Bulks/StatusApi.php#L45) |
| Upload binary content | POST | `/email/1/content` | [`Email\Resource1\ContentApi::post()`](../src/Api/Email/Resource1/ContentApi.php#L17) |
| Get domains | GET | `/email/1/domains` | [`Email\Resource1\DomainsApi::get()`](../src/Api/Email/Resource1/DomainsApi.php#L16) |
| Add domain | POST | `/email/1/domains` | [`Email\Resource1\DomainsApi::post()`](../src/Api/Email/Resource1/DomainsApi.php#L45) |
| Delete domain | DELETE | `/email/1/domains/{domainName}` | [`Email\Resource1\DomainsApi::deleteByDomainName()`](../src/Api/Email/Resource1/DomainsApi.php#L75) |
| Get domain details | GET | `/email/1/domains/{domainName}` | [`Email\Resource1\DomainsApi::getByDomainName()`](../src/Api/Email/Resource1/DomainsApi.php#L102) |
| Update domain tracking events | PUT | `/email/1/domains/{domainName}/tracking` | [`Email\Resource1\Domains\ByDomainName\TrackingApi::putByDomainName()`](../src/Api/Email/Resource1/Domains/ByDomainName/TrackingApi.php#L15) |
| Verify domain | POST | `/email/1/domains/{domainName}/verify` | [`Email\Resource1\Domains\ByDomainName\VerifyApi::postByDomainName()`](../src/Api/Email/Resource1/Domains/ByDomainName/VerifyApi.php#L14) |
| Get domain | GET | `/email/1/ip-management/domains/{domainId}` | [`Email\Resource1\IpManagement\DomainsApi::getByDomainId()`](../src/Api/Email/Resource1/IpManagement/DomainsApi.php#L15) |
| Assign IP pool to domain | POST | `/email/1/ip-management/domains/{domainId}/pools` | [`Email\Resource1\IpManagement\Domains\ByDomainId\PoolsApi::postByDomainId()`](../src/Api/Email/Resource1/IpManagement/Domains/ByDomainId/PoolsApi.php#L15) |
| Unassign IP pool from domain | DELETE | `/email/1/ip-management/domains/{domainId}/pools/{poolId}` | [`Email\Resource1\IpManagement\Domains\ByDomainId\PoolsApi::deleteByDomainIdAndPoolId()`](../src/Api/Email/Resource1/IpManagement/Domains/ByDomainId/PoolsApi.php#L45) |
| Update IP pool sending priority | PUT | `/email/1/ip-management/domains/{domainId}/pools/{poolId}` | [`Email\Resource1\IpManagement\Domains\ByDomainId\PoolsApi::putByDomainIdAndPoolId()`](../src/Api/Email/Resource1/IpManagement/Domains/ByDomainId/PoolsApi.php#L72) |
| Get IPs | GET | `/email/1/ip-management/ips` | [`Email\Resource1\IpManagement\IpsApi::get()`](../src/Api/Email/Resource1/IpManagement/IpsApi.php#L16) |
| Commission IP | POST | `/email/1/ip-management/ips/commission` | [`Email\Resource1\IpManagement\Ips\CommissionApi::post()`](../src/Api/Email/Resource1/IpManagement/Ips/CommissionApi.php#L14) |
| Decommission IP | DELETE | `/email/1/ip-management/ips/{ipId}` | [`Email\Resource1\IpManagement\IpsApi::deleteByIpId()`](../src/Api/Email/Resource1/IpManagement/IpsApi.php#L43) |
| Get IP | GET | `/email/1/ip-management/ips/{ipId}` | [`Email\Resource1\IpManagement\IpsApi::getByIpId()`](../src/Api/Email/Resource1/IpManagement/IpsApi.php#L70) |
| Get IPs (paginated) | GET | `/email/1/ip-management/paginated/ips` | [`Email\Resource1\IpManagement\Paginated\IpsApi::get()`](../src/Api/Email/Resource1/IpManagement/Paginated/IpsApi.php#L16) |
| Get IP pools (paginated) | GET | `/email/1/ip-management/paginated/pools` | [`Email\Resource1\IpManagement\Paginated\PoolsApi::get()`](../src/Api/Email/Resource1/IpManagement/Paginated/PoolsApi.php#L16) |
| Get IP pools | GET | `/email/1/ip-management/pools` | [`Email\Resource1\IpManagement\PoolsApi::get()`](../src/Api/Email/Resource1/IpManagement/PoolsApi.php#L17) |
| Create IP pool | POST | `/email/1/ip-management/pools` | [`Email\Resource1\IpManagement\PoolsApi::post()`](../src/Api/Email/Resource1/IpManagement/PoolsApi.php#L46) |
| Delete IP pool | DELETE | `/email/1/ip-management/pools/{poolId}` | [`Email\Resource1\IpManagement\PoolsApi::deleteByPoolId()`](../src/Api/Email/Resource1/IpManagement/PoolsApi.php#L76) |
| Get IP pool | GET | `/email/1/ip-management/pools/{poolId}` | [`Email\Resource1\IpManagement\PoolsApi::getByPoolId()`](../src/Api/Email/Resource1/IpManagement/PoolsApi.php#L103) |
| Update IP pool | PUT | `/email/1/ip-management/pools/{poolId}` | [`Email\Resource1\IpManagement\PoolsApi::putByPoolId()`](../src/Api/Email/Resource1/IpManagement/PoolsApi.php#L132) |
| Assign IP to pool | POST | `/email/1/ip-management/pools/{poolId}/ips` | [`Email\Resource1\IpManagement\Pools\ByPoolId\IpsApi::postByPoolId()`](../src/Api/Email/Resource1/IpManagement/Pools/ByPoolId/IpsApi.php#L15) |
| Unassign IP from pool | DELETE | `/email/1/ip-management/pools/{poolId}/ips/{ipId}` | [`Email\Resource1\IpManagement\Pools\ByPoolId\IpsApi::deleteByPoolIdAndIpId()`](../src/Api/Email/Resource1/IpManagement/Pools/ByPoolId/IpsApi.php#L45) |
| Get email message logs | GET | `/email/1/logs` | [`Email\Resource1\LogsApi::get()`](../src/Api/Email/Resource1/LogsApi.php#L15) |
| Get email delivery reports | GET | `/email/1/reports` | [`Email\Resource1\ReportsApi::get()`](../src/Api/Email/Resource1/ReportsApi.php#L16) |
| Delete suppressions | DELETE | `/email/1/suppressions` | [`Email\Resource1\SuppressionsApi::delete()`](../src/Api/Email/Resource1/SuppressionsApi.php#L15) |
| Get suppressions | GET | `/email/1/suppressions` | [`Email\Resource1\SuppressionsApi::get()`](../src/Api/Email/Resource1/SuppressionsApi.php#L43) |
| Add suppressions | POST | `/email/1/suppressions` | [`Email\Resource1\SuppressionsApi::post()`](../src/Api/Email/Resource1/SuppressionsApi.php#L72) |
| Get suppression domains | GET | `/email/1/suppressions/domains` | [`Email\Resource1\Suppressions\DomainsApi::get()`](../src/Api/Email/Resource1/Suppressions/DomainsApi.php#L15) |
| Get email templates | GET | `/email/1/templates` | [`Email\Resource1\TemplatesApi::get()`](../src/Api/Email/Resource1/TemplatesApi.php#L16) |
| Create email template | POST | `/email/1/templates` | [`Email\Resource1\TemplatesApi::post()`](../src/Api/Email/Resource1/TemplatesApi.php#L45) |
| Delete email template | DELETE | `/email/1/templates/{templateId}` | [`Email\Resource1\TemplatesApi::deleteByTemplateId()`](../src/Api/Email/Resource1/TemplatesApi.php#L75) |
| Get email template | GET | `/email/1/templates/{templateId}` | [`Email\Resource1\TemplatesApi::getByTemplateId()`](../src/Api/Email/Resource1/TemplatesApi.php#L102) |
| Patch email template | PATCH | `/email/1/templates/{templateId}` | [`Email\Resource1\TemplatesApi::patchByTemplateId()`](../src/Api/Email/Resource1/TemplatesApi.php#L131) |
| Update email template | PUT | `/email/1/templates/{templateId}` | [`Email\Resource1\TemplatesApi::putByTemplateId()`](../src/Api/Email/Resource1/TemplatesApi.php#L163) |
| Get email template attachments | GET | `/email/1/templates/{templateId}/attachments` | [`Email\Resource1\Templates\ByTemplateId\AttachmentsApi::getByTemplateId()`](../src/Api/Email/Resource1/Templates/ByTemplateId/AttachmentsApi.php#L18) |
| Upload email template attachment | POST | `/email/1/templates/{templateId}/attachments` | [`Email\Resource1\Templates\ByTemplateId\AttachmentsApi::postByTemplateId()`](../src/Api/Email/Resource1/Templates/ByTemplateId/AttachmentsApi.php#L47) |
| Delete email template attachment | DELETE | `/email/1/templates/{templateId}/attachments/{attachmentId}` | [`Email\Resource1\Templates\ByTemplateId\AttachmentsApi::deleteByTemplateIdAndAttachmentId()`](../src/Api/Email/Resource1/Templates/ByTemplateId/AttachmentsApi.php#L79) |
| Generate email template preview | POST | `/email/1/templates/{templateId}/preview` | [`Email\Resource1\Templates\ByTemplateId\PreviewApi::postByTemplateId()`](../src/Api/Email/Resource1/Templates/ByTemplateId/PreviewApi.php#L15) |
| Validate email address | POST | `/email/2/validation` | [`Email\Resource2\ValidationApi::post()`](../src/Api/Email/Resource2/ValidationApi.php#L16) |
| Get email validations | GET | `/email/2/validations` | [`Email\Resource2\ValidationsApi::get()`](../src/Api/Email/Resource2/ValidationsApi.php#L16) |
| Validate email addresses | POST | `/email/2/validations` | [`Email\Resource2\ValidationsApi::post()`](../src/Api/Email/Resource2/ValidationsApi.php#L45) |
| Send fully featured email | POST | `/email/3/send` | [`Email\Resource3\SendApi::post()`](../src/Api/Email/Resource3/SendApi.php#L15) |
| Get email message logs | GET | `/email/4/logs` | [`Email\Resource4\LogsApi::get()`](../src/Api/Email/Resource4/LogsApi.php#L15) |
| Send email messages | POST | `/email/4/messages` | [`Email\Resource4\MessagesApi::post()`](../src/Api/Email/Resource4/MessagesApi.php#L14) |
| Send MIME email | POST | `/email/4/mime` | [`Email\Resource4\MimeApi::post()`](../src/Api/Email/Resource4/MimeApi.php#L15) |
| Get email delivery reports | GET | `/email/4/reports` | [`Email\Resource4\ReportsApi::get()`](../src/Api/Email/Resource4/ReportsApi.php#L15) |
| Get forms | GET | `/forms/1/forms` | [`Forms\Resource1\FormsApi::get()`](../src/Api/Forms/Resource1/FormsApi.php#L16) |
| Get form | GET | `/forms/1/forms/{id}` | [`Forms\Resource1\FormsApi::getById()`](../src/Api/Forms/Resource1/FormsApi.php#L48) |
| Submit form data | POST | `/forms/1/forms/{id}/data` | [`Forms\Resource1\Forms\ById\DataApi::postById()`](../src/Api/Forms/Resource1/Forms/ById/DataApi.php#L18) |
| Increment form view count | POST | `/forms/1/forms/{id}/views` | [`Forms\Resource1\Forms\ById\ViewsApi::postById()`](../src/Api/Forms/Resource1/Forms/ById/ViewsApi.php#L15) |
| Get outbound Instagram message logs | GET | `/instagram/1/logs` | [`Instagram\Resource1\LogsApi::get()`](../src/Api/Instagram/Resource1/LogsApi.php#L15) |
| Send a Instagram message | POST | `/instagram/1/messages` | [`Instagram\Resource1\MessagesApi::post()`](../src/Api/Instagram/Resource1/MessagesApi.php#L15) |
| Get Instagram delivery reports | GET | `/instagram/1/reports` | [`Instagram\Resource1\ReportsApi::get()`](../src/Api/Instagram/Resource1/ReportsApi.php#L16) |
| Get outbound Kakao Alim message logs | GET | `/kakao-alim/1/logs` | [`KakaoAlim\Resource1\LogsApi::get()`](../src/Api/KakaoAlim/Resource1/LogsApi.php#L15) |
| Send a Kakao Alim message | POST | `/kakao-alim/1/messages` | [`KakaoAlim\Resource1\MessagesApi::post()`](../src/Api/KakaoAlim/Resource1/MessagesApi.php#L15) |
| Get Kakao Alim delivery reports | GET | `/kakao-alim/1/reports` | [`KakaoAlim\Resource1\ReportsApi::get()`](../src/Api/KakaoAlim/Resource1/ReportsApi.php#L16) |
| Get Brand Message templates | GET | `/kakao-brand-messages/1/templates` | [`KakaoBrandMessages\Resource1\TemplatesApi::get()`](../src/Api/KakaoBrandMessages/Resource1/TemplatesApi.php#L17) |
| Create Brand Message template | POST | `/kakao-brand-messages/1/templates` | [`KakaoBrandMessages\Resource1\TemplatesApi::post()`](../src/Api/KakaoBrandMessages/Resource1/TemplatesApi.php#L46) |
| Get Brand Message template | GET | `/kakao-brand-messages/1/templates/single` | [`KakaoBrandMessages\Resource1\Templates\SingleApi::get()`](../src/Api/KakaoBrandMessages/Resource1/Templates/SingleApi.php#L15) |
| Update Brand Message template | PUT | `/kakao-brand-messages/1/templates/{templateCode}` | [`KakaoBrandMessages\Resource1\TemplatesApi::putByTemplateCode()`](../src/Api/KakaoBrandMessages/Resource1/TemplatesApi.php#L76) |
| Get message logs | GET | `/kakao-chingu/1/logs` | [`KakaoChingu\Resource1\LogsApi::get()`](../src/Api/KakaoChingu/Resource1/LogsApi.php#L15) |
| Send a brand message | POST | `/kakao-chingu/1/messages` | [`KakaoChingu\Resource1\MessagesApi::post()`](../src/Api/KakaoChingu/Resource1/MessagesApi.php#L15) |
| Get brand message delivery reports | GET | `/kakao-chingu/1/reports` | [`KakaoChingu\Resource1\ReportsApi::get()`](../src/Api/KakaoChingu/Resource1/ReportsApi.php#L16) |
| Get outbound Kakao Sangdam message logs | GET | `/kakao-sangdam/1/logs` | [`KakaoSangdam\Resource1\LogsApi::get()`](../src/Api/KakaoSangdam/Resource1/LogsApi.php#L15) |
| Send a Kakao Sangdam message | POST | `/kakao-sangdam/1/messages` | [`KakaoSangdam\Resource1\MessagesApi::post()`](../src/Api/KakaoSangdam/Resource1/MessagesApi.php#L15) |
| Get Kakao Sangdam delivery reports | GET | `/kakao-sangdam/1/reports` | [`KakaoSangdam\Resource1\ReportsApi::get()`](../src/Api/KakaoSangdam/Resource1/ReportsApi.php#L16) |
| Get articles | GET | `/knowledge-base/1/articles` | [`KnowledgeBase\Resource1\ArticlesApi::get()`](../src/Api/KnowledgeBase/Resource1/ArticlesApi.php#L19) |
| Create article | POST | `/knowledge-base/1/articles` | [`KnowledgeBase\Resource1\ArticlesApi::post()`](../src/Api/KnowledgeBase/Resource1/ArticlesApi.php#L48) |
| Delete article | DELETE | `/knowledge-base/1/articles/{articleId}` | [`KnowledgeBase\Resource1\ArticlesApi::deleteByArticleId()`](../src/Api/KnowledgeBase/Resource1/ArticlesApi.php#L78) |
| Get article | GET | `/knowledge-base/1/articles/{articleId}` | [`KnowledgeBase\Resource1\ArticlesApi::getByArticleId()`](../src/Api/KnowledgeBase/Resource1/ArticlesApi.php#L105) |
| Update article | PUT | `/knowledge-base/1/articles/{articleId}` | [`KnowledgeBase\Resource1\ArticlesApi::putByArticleId()`](../src/Api/KnowledgeBase/Resource1/ArticlesApi.php#L136) |
| Get article comments | GET | `/knowledge-base/1/articles/{articleId}/comments` | [`KnowledgeBase\Resource1\Articles\ByArticleId\CommentsApi::getByArticleId()`](../src/Api/KnowledgeBase/Resource1/Articles/ByArticleId/CommentsApi.php#L17) |
| Create comment | POST | `/knowledge-base/1/articles/{articleId}/comments` | [`KnowledgeBase\Resource1\Articles\ByArticleId\CommentsApi::postByArticleId()`](../src/Api/KnowledgeBase/Resource1/Articles/ByArticleId/CommentsApi.php#L46) |
| Delete comment | DELETE | `/knowledge-base/1/articles/{articleId}/comments/{commentId}` | [`KnowledgeBase\Resource1\Articles\ByArticleId\CommentsApi::deleteByArticleIdAndCommentId()`](../src/Api/KnowledgeBase/Resource1/Articles/ByArticleId/CommentsApi.php#L78) |
| Update comment | PUT | `/knowledge-base/1/articles/{articleId}/comments/{commentId}` | [`KnowledgeBase\Resource1\Articles\ByArticleId\CommentsApi::putByArticleIdAndCommentId()`](../src/Api/KnowledgeBase/Resource1/Articles/ByArticleId/CommentsApi.php#L105) |
| Get article versions | GET | `/knowledge-base/1/articles/{articleId}/history` | [`KnowledgeBase\Resource1\Articles\ByArticleId\HistoryApi::getByArticleId()`](../src/Api/KnowledgeBase/Resource1/Articles/ByArticleId/HistoryApi.php#L16) |
| Update article status | PATCH | `/knowledge-base/1/articles/{articleId}/status` | [`KnowledgeBase\Resource1\Articles\ByArticleId\StatusApi::patchByArticleId()`](../src/Api/KnowledgeBase/Resource1/Articles/ByArticleId/StatusApi.php#L15) |
| Upload attachment | POST | `/knowledge-base/1/attachments` | [`KnowledgeBase\Resource1\AttachmentsApi::post()`](../src/Api/KnowledgeBase/Resource1/AttachmentsApi.php#L16) |
| Delete attachment | DELETE | `/knowledge-base/1/attachments/{attachmentId}` | [`KnowledgeBase\Resource1\AttachmentsApi::deleteByAttachmentId()`](../src/Api/KnowledgeBase/Resource1/AttachmentsApi.php#L46) |
| Get attachment details | GET | `/knowledge-base/1/attachments/{attachmentId}` | [`KnowledgeBase\Resource1\AttachmentsApi::getByAttachmentId()`](../src/Api/KnowledgeBase/Resource1/AttachmentsApi.php#L73) |
| Get attachment linked article | GET | `/knowledge-base/1/attachments/{attachmentId}/linked-article` | [`KnowledgeBase\Resource1\Attachments\ByAttachmentId\LinkedArticleApi::getByAttachmentId()`](../src/Api/KnowledgeBase/Resource1/Attachments/ByAttachmentId/LinkedArticleApi.php#L15) |
| Get categories | GET | `/knowledge-base/1/categories` | [`KnowledgeBase\Resource1\CategoriesApi::get()`](../src/Api/KnowledgeBase/Resource1/CategoriesApi.php#L15) |
| Create content tree node | POST | `/knowledge-base/1/content-tree/nodes` | [`KnowledgeBase\Resource1\ContentTree\NodesApi::post()`](../src/Api/KnowledgeBase/Resource1/ContentTree/NodesApi.php#L17) |
| Get content tree categories | GET | `/knowledge-base/1/content-tree/nodes/categories` | [`KnowledgeBase\Resource1\ContentTree\Nodes\CategoriesApi::get()`](../src/Api/KnowledgeBase/Resource1/ContentTree/Nodes/CategoriesApi.php#L15) |
| Delete content tree node | DELETE | `/knowledge-base/1/content-tree/nodes/{nodeId}` | [`KnowledgeBase\Resource1\ContentTree\NodesApi::deleteByNodeId()`](../src/Api/KnowledgeBase/Resource1/ContentTree/NodesApi.php#L47) |
| Get content tree node | GET | `/knowledge-base/1/content-tree/nodes/{nodeId}` | [`KnowledgeBase\Resource1\ContentTree\NodesApi::getByNodeId()`](../src/Api/KnowledgeBase/Resource1/ContentTree/NodesApi.php#L74) |
| Update content tree node | PUT | `/knowledge-base/1/content-tree/nodes/{nodeId}` | [`KnowledgeBase\Resource1\ContentTree\NodesApi::putByNodeId()`](../src/Api/KnowledgeBase/Resource1/ContentTree/NodesApi.php#L103) |
| Move content tree node | POST | `/knowledge-base/1/content-tree/nodes/{nodeId}/move` | [`KnowledgeBase\Resource1\ContentTree\Nodes\ByNodeId\MoveApi::postByNodeId()`](../src/Api/KnowledgeBase/Resource1/ContentTree/Nodes/ByNodeId/MoveApi.php#L14) |
| Get folders | GET | `/knowledge-base/1/folders` | [`KnowledgeBase\Resource1\FoldersApi::get()`](../src/Api/KnowledgeBase/Resource1/FoldersApi.php#L15) |
| Search knowledge base | POST | `/knowledge-base/1/search` | [`KnowledgeBase\Resource1\SearchApi::post()`](../src/Api/KnowledgeBase/Resource1/SearchApi.php#L15) |
| Get tags | GET | `/knowledge-base/1/tags` | [`KnowledgeBase\Resource1\TagsApi::get()`](../src/Api/KnowledgeBase/Resource1/TagsApi.php#L18) |
| Create tag | POST | `/knowledge-base/1/tags` | [`KnowledgeBase\Resource1\TagsApi::post()`](../src/Api/KnowledgeBase/Resource1/TagsApi.php#L47) |
| Get tag | GET | `/knowledge-base/1/tags/{tagId}` | [`KnowledgeBase\Resource1\TagsApi::getByTagId()`](../src/Api/KnowledgeBase/Resource1/TagsApi.php#L77) |
| Update tag | PUT | `/knowledge-base/1/tags/{tagId}` | [`KnowledgeBase\Resource1\TagsApi::putByTagId()`](../src/Api/KnowledgeBase/Resource1/TagsApi.php#L106) |
| Get outbound LINE Official Account message logs | GET | `/line-oa/1/logs` | [`LineOa\Resource1\LogsApi::get()`](../src/Api/LineOa/Resource1/LogsApi.php#L15) |
| Send a LINE Official Account message | POST | `/line-oa/1/messages` | [`LineOa\Resource1\MessagesApi::post()`](../src/Api/LineOa/Resource1/MessagesApi.php#L15) |
| Get LINE Official Account delivery reports | GET | `/line-oa/1/reports` | [`LineOa\Resource1\ReportsApi::get()`](../src/Api/LineOa/Resource1/ReportsApi.php#L16) |
| Send a LINE message | POST | `/line/1/messages` | [`Line\Resource1\MessagesApi::post()`](../src/Api/Line/Resource1/MessagesApi.php#L15) |
| Get LON delivery reports | GET | `/line/1/reports` | [`Line\Resource1\ReportsApi::get()`](../src/Api/Line/Resource1/ReportsApi.php#L16) |
| Invalidate authenticated session | DELETE | `/livechat/1/widgets/{widgetId}/sessions/{sessionId}` | [`Livechat\Resource1\Widgets\ByWidgetId\SessionsApi::deleteByWidgetIdAndSessionId()`](../src/Api/Livechat/Resource1/Widgets/ByWidgetId/SessionsApi.php#L14) |
| Get markup language configurations | GET | `/markuplanguage/1/config` | [`Markuplanguage\Resource1\ConfigApi::get()`](../src/Api/Markuplanguage/Resource1/ConfigApi.php#L18) |
| Create a markup language configuration | POST | `/markuplanguage/1/config` | [`Markuplanguage\Resource1\ConfigApi::post()`](../src/Api/Markuplanguage/Resource1/ConfigApi.php#L47) |
| Delete a markup language configuration | DELETE | `/markuplanguage/1/config/{configId}` | [`Markuplanguage\Resource1\ConfigApi::deleteByConfigId()`](../src/Api/Markuplanguage/Resource1/ConfigApi.php#L77) |
| Get a markup language configuration | GET | `/markuplanguage/1/config/{configId}` | [`Markuplanguage\Resource1\ConfigApi::getByConfigId()`](../src/Api/Markuplanguage/Resource1/ConfigApi.php#L106) |
| Update a markup language configuration | PUT | `/markuplanguage/1/config/{configId}` | [`Markuplanguage\Resource1\ConfigApi::putByConfigId()`](../src/Api/Markuplanguage/Resource1/ConfigApi.php#L135) |
| Create markup language call | POST | `/markuplanguage/1/create` | [`Markuplanguage\Resource1\CreateApi::post()`](../src/Api/Markuplanguage/Resource1/CreateApi.php#L14) |
| Delete recording | DELETE | `/markuplanguage/1/recordings` | [`Markuplanguage\Resource1\RecordingsApi::delete()`](../src/Api/Markuplanguage/Resource1/RecordingsApi.php#L15) |
| Get recordings | GET | `/markuplanguage/1/recordings` | [`Markuplanguage\Resource1\RecordingsApi::get()`](../src/Api/Markuplanguage/Resource1/RecordingsApi.php#L44) |
| Download recording file | GET | `/markuplanguage/1/recordings/files/{fileId}` | [`Markuplanguage\Resource1\Recordings\FilesApi::getByFileId()`](../src/Api/Markuplanguage/Resource1/Recordings/FilesApi.php#L18) |
| Send a Messages API event | POST | `/messages-api/1/events` | [`MessagesApi\Resource1\EventsApi::post()`](../src/Api/MessagesApi/Resource1/EventsApi.php#L15) |
| Get inbound messages | GET | `/messages-api/1/inbound` | [`MessagesApi\Resource1\InboundApi::get()`](../src/Api/MessagesApi/Resource1/InboundApi.php#L15) |
| Send a Messages API message | POST | `/messages-api/1/messages` | [`MessagesApi\Resource1\MessagesApi::post()`](../src/Api/MessagesApi/Resource1/MessagesApi.php#L15) |
| Validate a Messages API message | POST | `/messages-api/1/messages/validate` | [`MessagesApi\Resource1\Messages\ValidateApi::post()`](../src/Api/MessagesApi/Resource1/Messages/ValidateApi.php#L14) |
| Get delivery reports | GET | `/messages-api/1/reports` | [`MessagesApi\Resource1\ReportsApi::get()`](../src/Api/MessagesApi/Resource1/ReportsApi.php#L15) |
| Get ad accounts | GET | `/messenger/1/ad-accounts` | [`Messenger\Resource1\AdAccountsApi::get()`](../src/Api/Messenger/Resource1/AdAccountsApi.php#L14) |
| Get audiences | GET | `/messenger/1/audiences` | [`Messenger\Resource1\AudiencesApi::get()`](../src/Api/Messenger/Resource1/AudiencesApi.php#L16) |
| Create custom audience | POST | `/messenger/1/audiences` | [`Messenger\Resource1\AudiencesApi::post()`](../src/Api/Messenger/Resource1/AudiencesApi.php#L45) |
| Delete audience | DELETE | `/messenger/1/audiences/{audienceId}` | [`Messenger\Resource1\AudiencesApi::deleteByAudienceId()`](../src/Api/Messenger/Resource1/AudiencesApi.php#L75) |
| Remove users from audience | DELETE | `/messenger/1/audiences/{audienceId}/users` | [`Messenger\Resource1\Audiences\ByAudienceId\UsersApi::deleteByAudienceId()`](../src/Api/Messenger/Resource1/Audiences/ByAudienceId/UsersApi.php#L15) |
| Upload users to audience | POST | `/messenger/1/audiences/{audienceId}/users` | [`Messenger\Resource1\Audiences\ByAudienceId\UsersApi::postByAudienceId()`](../src/Api/Messenger/Resource1/Audiences/ByAudienceId/UsersApi.php#L47) |
| Get campaigns | GET | `/messenger/1/campaigns` | [`Messenger\Resource1\CampaignsApi::get()`](../src/Api/Messenger/Resource1/CampaignsApi.php#L16) |
| Create campaign | POST | `/messenger/1/campaigns` | [`Messenger\Resource1\CampaignsApi::post()`](../src/Api/Messenger/Resource1/CampaignsApi.php#L43) |
| Delete campaign | DELETE | `/messenger/1/campaigns/{campaignId}` | [`Messenger\Resource1\CampaignsApi::deleteByCampaignId()`](../src/Api/Messenger/Resource1/CampaignsApi.php#L73) |
| Get outbound Messenger message logs | GET | `/messenger/1/logs` | [`Messenger\Resource1\LogsApi::get()`](../src/Api/Messenger/Resource1/LogsApi.php#L15) |
| Send a Messenger message | POST | `/messenger/1/messages` | [`Messenger\Resource1\MessagesApi::post()`](../src/Api/Messenger/Resource1/MessagesApi.php#L15) |
| Get marketing subscriptions | GET | `/messenger/1/pages/{pageId}/subscriptions` | [`Messenger\Resource1\Pages\ByPageId\SubscriptionsApi::getByPageId()`](../src/Api/Messenger/Resource1/Pages/ByPageId/SubscriptionsApi.php#L18) |
| Delete marketing subscription | DELETE | `/messenger/1/pages/{pageId}/subscriptions/{notificationMessagesToken}` | [`Messenger\Resource1\Pages\ByPageId\SubscriptionsApi::deleteByPageIdAndNotificationMessagesToken()`](../src/Api/Messenger/Resource1/Pages/ByPageId/SubscriptionsApi.php#L49) |
| Get Messenger delivery reports | GET | `/messenger/1/reports` | [`Messenger\Resource1\ReportsApi::get()`](../src/Api/Messenger/Resource1/ReportsApi.php#L16) |
| Query aggregated traffic data | POST | `/metrics/1/query-aggregate-data` | [`Metrics\Resource1\QueryAggregateDataApi::post()`](../src/Api/Metrics/Resource1/QueryAggregateDataApi.php#L14) |
| Get status of query aggregate data request | GET | `/metrics/1/requests/{requestId}` | [`Metrics\Resource1\RequestsApi::getByRequestId()`](../src/Api/Metrics/Resource1/RequestsApi.php#L15) |
| National Identity Number check | POST | `/mi/national-identity-number/1/check` | [`Mi\NationalIdentityNumber\Resource1\CheckApi::post()`](../src/Api/Mi/NationalIdentityNumber/Resource1/CheckApi.php#L17) |
| Number Intelligence | POST | `/mi/number-intelligence/1/query` | [`Mi\NumberIntelligence\Resource1\QueryApi::post()`](../src/Api/Mi/NumberIntelligence/Resource1/QueryApi.php#L15) |
| SIM Swap | POST | `/mi/simswap/1/check` | [`Mi\Simswap\Resource1\CheckApi::post()`](../src/Api/Mi/Simswap/Resource1/CheckApi.php#L15) |
| Silent Mobile Verification | POST | `/mi/verification/1/verify` | [`Mi\Verification\Resource1\VerifyApi::post()`](../src/Api/Mi/Verification/Resource1/VerifyApi.php#L15) |
| Advanced Silent Mobile Verification | POST | `/mi/verification/1/verify/advanced` | [`Mi\Verification\Resource1\Verify\AdvancedApi::post()`](../src/Api/Mi/Verification/Resource1/Verify/AdvancedApi.php#L17) |
| Synchronous Silent Mobile Verification | POST | `/mi/verification/1/verify/synchronous` | [`Mi\Verification\Resource1\Verify\SynchronousApi::post()`](../src/Api/Mi/Verification/Resource1/Verify/SynchronousApi.php#L17) |
| Zero rated request verify | POST | `/mi/verification/1/verify/zero-rated` | [`Mi\Verification\Resource1\Verify\ZeroRatedApi::post()`](../src/Api/Mi/Verification/Resource1/Verify/ZeroRatedApi.php#L17) |
| Zero rated request initialization | POST | `/mi/verification/1/zero-rated/init` | [`Mi\Verification\Resource1\ZeroRated\InitApi::post()`](../src/Api/Mi/Verification/Resource1/ZeroRated/InitApi.php#L15) |
| Send MMS message | POST | `/mms/1/advanced` | [`Mms\Resource1\AdvancedApi::post()`](../src/Api/Mms/Resource1/AdvancedApi.php#L16) |
| Upload binary content | POST | `/mms/1/content` | [`Mms\Resource1\ContentApi::post()`](../src/Api/Mms/Resource1/ContentApi.php#L18) |
| Get inbound MMS messages | GET | `/mms/1/inbox/reports` | [`Mms\Resource1\Inbox\ReportsApi::get()`](../src/Api/Mms/Resource1/Inbox/ReportsApi.php#L15) |
| Get MMS message logs | GET | `/mms/2/logs` | [`Mms\Resource2\LogsApi::get()`](../src/Api/Mms/Resource2/LogsApi.php#L15) |
| Send MMS messages | POST | `/mms/2/messages` | [`Mms\Resource2\MessagesApi::post()`](../src/Api/Mms/Resource2/MessagesApi.php#L15) |
| Get MMS delivery reports | GET | `/mms/2/reports` | [`Mms\Resource2\ReportsApi::get()`](../src/Api/Mms/Resource2/ReportsApi.php#L16) |
| Add participants to flow | POST | `/moments/1/flows/{campaignId}/participants` | [`Moments\Resource1\Flows\ByCampaignId\ParticipantsApi::postByCampaignId()`](../src/Api/Moments/Resource1/Flows/ByCampaignId/ParticipantsApi.php#L16) |
| Get a report on participants added to flow | GET | `/moments/1/flows/{campaignId}/participants/report` | [`Moments\Resource1\Flows\ByCampaignId\Participants\ReportApi::getByCampaignId()`](../src/Api/Moments/Resource1/Flows/ByCampaignId/Participants/ReportApi.php#L16) |
| Get Network Reports metadata | GET | `/number-activation-state/1/network-reports` | [`NumberActivationState\Resource1\NetworkReportsApi::get()`](../src/Api/NumberActivationState/Resource1/NetworkReportsApi.php#L15) |
| Get Network Report content | GET | `/number-activation-state/1/network-reports/{reportId}/records` | [`NumberActivationState\Resource1\NetworkReports\ByReportId\RecordsApi::getByReportId()`](../src/Api/NumberActivationState/Resource1/NetworkReports/ByReportId/RecordsApi.php#L17) |
| Submit Campaign Info for AI Review | POST | `/number-registration/1/automatic-review` | [`NumberRegistration\Resource1\AutomaticReviewApi::post()`](../src/Api/NumberRegistration/Resource1/AutomaticReviewApi.php#L15) |
| Submit Existing Campaign for AI Review | POST | `/number-registration/1/automatic-review/campaigns/{campaignUuid}` | [`NumberRegistration\Resource1\AutomaticReview\CampaignsApi::postByCampaignUuid()`](../src/Api/NumberRegistration/Resource1/AutomaticReview/CampaignsApi.php#L15) |
| Get AI Review Results | GET | `/number-registration/1/automatic-review/{requestUuid}` | [`NumberRegistration\Resource1\AutomaticReviewApi::getByRequestUuid()`](../src/Api/NumberRegistration/Resource1/AutomaticReviewApi.php#L45) |
| Get Brands | GET | `/number-registration/1/brands` | [`NumberRegistration\Resource1\BrandsApi::get()`](../src/Api/NumberRegistration/Resource1/BrandsApi.php#L25) |
| Create Brand | POST | `/number-registration/1/brands` | [`NumberRegistration\Resource1\BrandsApi::post()`](../src/Api/NumberRegistration/Resource1/BrandsApi.php#L58) |
| Delete Brand | DELETE | `/number-registration/1/brands/{brandId}` | [`NumberRegistration\Resource1\BrandsApi::deleteByBrandId()`](../src/Api/NumberRegistration/Resource1/BrandsApi.php#L92) |
| Get Brand | GET | `/number-registration/1/brands/{brandId}` | [`NumberRegistration\Resource1\BrandsApi::getByBrandId()`](../src/Api/NumberRegistration/Resource1/BrandsApi.php#L119) |
| Update Brand | PUT | `/number-registration/1/brands/{brandId}` | [`NumberRegistration\Resource1\BrandsApi::putByBrandId()`](../src/Api/NumberRegistration/Resource1/BrandsApi.php#L148) |
| Submit Brand Identity Appeal | POST | `/number-registration/1/brands/{brandId}/appeal` | [`NumberRegistration\Resource1\Brands\ByBrandId\AppealApi::postByBrandId()`](../src/Api/NumberRegistration/Resource1/Brands/ByBrandId/AppealApi.php#L15) |
| Get Brand Appeals | GET | `/number-registration/1/brands/{brandId}/appeals` | [`NumberRegistration\Resource1\Brands\ByBrandId\AppealsApi::getByBrandId()`](../src/Api/NumberRegistration/Resource1/Brands/ByBrandId/AppealsApi.php#L15) |
| Request Brand Authentication+ Verification | POST | `/number-registration/1/brands/{brandId}/brand-auth-verification` | [`NumberRegistration\Resource1\Brands\ByBrandId\BrandAuthVerificationApi::postByBrandId()`](../src/Api/NumberRegistration/Resource1/Brands/ByBrandId/BrandAuthVerificationApi.php#L14) |
| Register Brand | POST | `/number-registration/1/brands/{brandId}/register` | [`NumberRegistration\Resource1\Brands\ByBrandId\RegisterApi::postByBrandId()`](../src/Api/NumberRegistration/Resource1/Brands/ByBrandId/RegisterApi.php#L14) |
| Get Brand Registrar Statuses | GET | `/number-registration/1/brands/{brandId}/registrar-statuses` | [`NumberRegistration\Resource1\Brands\ByBrandId\RegistrarStatusesApi::getByBrandId()`](../src/Api/NumberRegistration/Resource1/Brands/ByBrandId/RegistrarStatusesApi.php#L16) |
| Resend 2FA Email For Brand Authentication | POST | `/number-registration/1/brands/{brandId}/resend2fa` | [`NumberRegistration\Resource1\Brands\ByBrandId\Resend2faApi::postByBrandId()`](../src/Api/NumberRegistration/Resource1/Brands/ByBrandId/Resend2faApi.php#L14) |
| Get Brand Vets | GET | `/number-registration/1/brands/{brandId}/vets` | [`NumberRegistration\Resource1\Brands\ByBrandId\VetsApi::getByBrandId()`](../src/Api/NumberRegistration/Resource1/Brands/ByBrandId/VetsApi.php#L17) |
| Vet Brand | POST | `/number-registration/1/brands/{brandId}/vets` | [`NumberRegistration\Resource1\Brands\ByBrandId\VetsApi::postByBrandId()`](../src/Api/NumberRegistration/Resource1/Brands/ByBrandId/VetsApi.php#L48) |
| Import Existing Brand Vet | PUT | `/number-registration/1/brands/{brandId}/vets/import` | [`NumberRegistration\Resource1\Brands\ByBrandId\Vets\ImportApi::putByBrandId()`](../src/Api/NumberRegistration/Resource1/Brands/ByBrandId/Vets/ImportApi.php#L15) |
| Get Brand Vet | GET | `/number-registration/1/brands/{brandId}/vets/{vetId}` | [`NumberRegistration\Resource1\Brands\ByBrandId\VetsApi::getByBrandIdAndVetId()`](../src/Api/NumberRegistration/Resource1/Brands/ByBrandId/VetsApi.php#L80) |
| Update Brand Vet | PUT | `/number-registration/1/brands/{brandId}/vets/{vetId}` | [`NumberRegistration\Resource1\Brands\ByBrandId\VetsApi::putByBrandIdAndVetId()`](../src/Api/NumberRegistration/Resource1/Brands/ByBrandId/VetsApi.php#L109) |
| Get Brand Enhanced Vet Report | GET | `/number-registration/1/brands/{brandId}/vets/{vetId}/report` | [`NumberRegistration\Resource1\Brands\ByBrandId\Vets\ByVetId\ReportApi::getByBrandIdAndVetId()`](../src/Api/NumberRegistration/Resource1/Brands/ByBrandId/Vets/ByVetId/ReportApi.php#L22) |
| Start Campaign Builder | POST | `/number-registration/1/campaign-builder` | [`NumberRegistration\Resource1\CampaignBuilderApi::post()`](../src/Api/NumberRegistration/Resource1/CampaignBuilderApi.php#L18) |
| Get Campaign Builder Results | GET | `/number-registration/1/campaign-builder/{requestUuid}` | [`NumberRegistration\Resource1\CampaignBuilderApi::getByRequestUuid()`](../src/Api/NumberRegistration/Resource1/CampaignBuilderApi.php#L48) |
| Get Campaigns | GET | `/number-registration/1/campaigns` | [`NumberRegistration\Resource1\CampaignsApi::get()`](../src/Api/NumberRegistration/Resource1/CampaignsApi.php#L22) |
| Create Campaign | POST | `/number-registration/1/campaigns` | [`NumberRegistration\Resource1\CampaignsApi::post()`](../src/Api/NumberRegistration/Resource1/CampaignsApi.php#L55) |
| Get Campaign Priorities | GET | `/number-registration/1/campaigns/priorities` | [`NumberRegistration\Resource1\Campaigns\PrioritiesApi::get()`](../src/Api/NumberRegistration/Resource1/Campaigns/PrioritiesApi.php#L14) |
| Create Toll Free Campaign | POST | `/number-registration/1/campaigns/toll-free` | [`NumberRegistration\Resource1\Campaigns\TollFreeApi::post()`](../src/Api/NumberRegistration/Resource1/Campaigns/TollFreeApi.php#L21) |
| Delete Campaign | DELETE | `/number-registration/1/campaigns/{campaignId}` | [`NumberRegistration\Resource1\CampaignsApi::deleteByCampaignId()`](../src/Api/NumberRegistration/Resource1/CampaignsApi.php#L89) |
| Get Campaign | GET | `/number-registration/1/campaigns/{campaignId}` | [`NumberRegistration\Resource1\CampaignsApi::getByCampaignId()`](../src/Api/NumberRegistration/Resource1/CampaignsApi.php#L116) |
| Update Campaign | PUT | `/number-registration/1/campaigns/{campaignId}` | [`NumberRegistration\Resource1\CampaignsApi::putByCampaignId()`](../src/Api/NumberRegistration/Resource1/CampaignsApi.php#L149) |
| Add Numbers to Registered Campaign | POST | `/number-registration/1/campaigns/{campaignId}/add-numbers` | [`NumberRegistration\Resource1\Campaigns\ByCampaignId\AddNumbersApi::postByCampaignId()`](../src/Api/NumberRegistration/Resource1/Campaigns/ByCampaignId/AddNumbersApi.php#L14) |
| Appeal Campaign | POST | `/number-registration/1/campaigns/{campaignId}/appeal` | [`NumberRegistration\Resource1\Campaigns\ByCampaignId\AppealApi::postByCampaignId()`](../src/Api/NumberRegistration/Resource1/Campaigns/ByCampaignId/AppealApi.php#L14) |
| Deregister Campaign | POST | `/number-registration/1/campaigns/{campaignId}/deregister` | [`NumberRegistration\Resource1\Campaigns\ByCampaignId\DeregisterApi::postByCampaignId()`](../src/Api/NumberRegistration/Resource1/Campaigns/ByCampaignId/DeregisterApi.php#L14) |
| Get Campaign Network Statuses | GET | `/number-registration/1/campaigns/{campaignId}/network-statuses` | [`NumberRegistration\Resource1\Campaigns\ByCampaignId\NetworkStatusesApi::getByCampaignId()`](../src/Api/NumberRegistration/Resource1/Campaigns/ByCampaignId/NetworkStatusesApi.php#L16) |
| Attach Number Pool to Campaign | POST | `/number-registration/1/campaigns/{campaignId}/number-pool/attach` | [`NumberRegistration\Resource1\Campaigns\ByCampaignId\NumberPool\AttachApi::postByCampaignId()`](../src/Api/NumberRegistration/Resource1/Campaigns/ByCampaignId/NumberPool/AttachApi.php#L14) |
| Detach Number Pool from Campaign | POST | `/number-registration/1/campaigns/{campaignId}/number-pool/detach` | [`NumberRegistration\Resource1\Campaigns\ByCampaignId\NumberPool\DetachApi::postByCampaignId()`](../src/Api/NumberRegistration/Resource1/Campaigns/ByCampaignId/NumberPool/DetachApi.php#L14) |
| Get Campaign numbers | GET | `/number-registration/1/campaigns/{campaignId}/numbers` | [`NumberRegistration\Resource1\Campaigns\ByCampaignId\NumbersApi::getByCampaignId()`](../src/Api/NumberRegistration/Resource1/Campaigns/ByCampaignId/NumbersApi.php#L15) |
| Submit Campaign | POST | `/number-registration/1/campaigns/{campaignId}/register` | [`NumberRegistration\Resource1\Campaigns\ByCampaignId\RegisterApi::postByCampaignId()`](../src/Api/NumberRegistration/Resource1/Campaigns/ByCampaignId/RegisterApi.php#L14) |
| Remove Numbers from Registered Campaign | POST | `/number-registration/1/campaigns/{campaignId}/remove-numbers` | [`NumberRegistration\Resource1\Campaigns\ByCampaignId\RemoveNumbersApi::postByCampaignId()`](../src/Api/NumberRegistration/Resource1/Campaigns/ByCampaignId/RemoveNumbersApi.php#L14) |
| Update Registered Campaign | POST | `/number-registration/1/campaigns/{campaignId}/update-registration` | [`NumberRegistration\Resource1\Campaigns\ByCampaignId\UpdateRegistrationApi::postByCampaignId()`](../src/Api/NumberRegistration/Resource1/Campaigns/ByCampaignId/UpdateRegistrationApi.php#L14) |
| Upload Document | POST | `/number-registration/1/documents` | [`NumberRegistration\Resource1\DocumentsApi::post()`](../src/Api/NumberRegistration/Resource1/DocumentsApi.php#L20) |
| Download Document | GET | `/number-registration/1/documents/{documentId}` | [`NumberRegistration\Resource1\DocumentsApi::getByDocumentId()`](../src/Api/NumberRegistration/Resource1/DocumentsApi.php#L56) |
| Get Document Metadata | GET | `/number-registration/1/documents/{documentId}/metadata` | [`NumberRegistration\Resource1\Documents\ByDocumentId\MetadataApi::getByDocumentId()`](../src/Api/NumberRegistration/Resource1/Documents/ByDocumentId/MetadataApi.php#L15) |
| Get Owned Number Pools | GET | `/number-registration/1/number-pools` | [`NumberRegistration\Resource1\NumberPoolsApi::get()`](../src/Api/NumberRegistration/Resource1/NumberPoolsApi.php#L15) |
| Get businesses | GET | `/number-reputation/1/businesses` | [`NumberReputation\Resource1\BusinessesApi::get()`](../src/Api/NumberReputation/Resource1/BusinessesApi.php#L18) |
| Register a new business | POST | `/number-reputation/1/businesses` | [`NumberReputation\Resource1\BusinessesApi::post()`](../src/Api/NumberReputation/Resource1/BusinessesApi.php#L47) |
| Remove access to a business | DELETE | `/number-reputation/1/businesses/{businessId}` | [`NumberReputation\Resource1\BusinessesApi::deleteByBusinessId()`](../src/Api/NumberReputation/Resource1/BusinessesApi.php#L77) |
| Get business | GET | `/number-reputation/1/businesses/{businessId}` | [`NumberReputation\Resource1\BusinessesApi::getByBusinessId()`](../src/Api/NumberReputation/Resource1/BusinessesApi.php#L104) |
| Update business registration info | PUT | `/number-reputation/1/businesses/{businessId}` | [`NumberReputation\Resource1\BusinessesApi::putByBusinessId()`](../src/Api/NumberReputation/Resource1/BusinessesApi.php#L133) |
| Remove phone numbers | DELETE | `/number-reputation/1/businesses/{businessId}/numbers` | [`NumberReputation\Resource1\Businesses\ByBusinessId\NumbersApi::deleteByBusinessId()`](../src/Api/NumberReputation/Resource1/Businesses/ByBusinessId/NumbersApi.php#L16) |
| Get business phone numbers | GET | `/number-reputation/1/businesses/{businessId}/numbers` | [`NumberReputation\Resource1\Businesses\ByBusinessId\NumbersApi::getByBusinessId()`](../src/Api/NumberReputation/Resource1/Businesses/ByBusinessId/NumbersApi.php#L45) |
| Register phone numbers | POST | `/number-reputation/1/businesses/{businessId}/numbers` | [`NumberReputation\Resource1\Businesses\ByBusinessId\NumbersApi::postByBusinessId()`](../src/Api/NumberReputation/Resource1/Businesses/ByBusinessId/NumbersApi.php#L76) |
| Get phone number registration jobs | GET | `/number-reputation/1/businesses/{businessId}/numbers/jobs` | [`NumberReputation\Resource1\Businesses\ByBusinessId\Numbers\JobsApi::getByBusinessId()`](../src/Api/NumberReputation/Resource1/Businesses/ByBusinessId/Numbers/JobsApi.php#L16) |
| Get phone numbers (cross-business) | GET | `/number-reputation/1/numbers` | [`NumberReputation\Resource1\NumbersApi::get()`](../src/Api/NumberReputation/Resource1/NumbersApi.php#L15) |
| Check reputation for phone numbers | POST | `/number-reputation/1/reputation` | [`NumberReputation\Resource1\ReputationApi::post()`](../src/Api/NumberReputation/Resource1/ReputationApi.php#L14) |
| Query phone number attributes | POST | `/number-risk-score/1/query` | [`NumberRiskScore\Resource1\QueryApi::post()`](../src/Api/NumberRiskScore/Resource1/QueryApi.php#L14) |
| Get Number Context logs | GET | `/number/1/logs` | [`Number\Resource1\LogsApi::get()`](../src/Api/Number/Resource1/LogsApi.php#L16) |
| Number Context lookup (async) | POST | `/number/1/notify` | [`Number\Resource1\NotifyApi::post()`](../src/Api/Number/Resource1/NotifyApi.php#L16) |
| Number Context lookup | POST | `/number/1/query` | [`Number\Resource1\QueryApi::post()`](../src/Api/Number/Resource1/QueryApi.php#L16) |
| List owned numbers | GET | `/numbers/1/numbers` | [`Numbers\Resource1\NumbersApi::get()`](../src/Api/Numbers/Resource1/NumbersApi.php#L16) |
| Purchase number | POST | `/numbers/1/numbers` | [`Numbers\Resource1\NumbersApi::post()`](../src/Api/Numbers/Resource1/NumbersApi.php#L45) |
| Get available numbers | GET | `/numbers/1/numbers/available` | [`Numbers\Resource1\Numbers\AvailableApi::get()`](../src/Api/Numbers/Resource1/Numbers/AvailableApi.php#L15) |
| Cancel number | DELETE | `/numbers/1/numbers/{numberKey}` | [`Numbers\Resource1\NumbersApi::deleteByNumberKey()`](../src/Api/Numbers/Resource1/NumbersApi.php#L75) |
| Get single owned number | GET | `/numbers/1/numbers/{numberKey}` | [`Numbers\Resource1\NumbersApi::getByNumberKey()`](../src/Api/Numbers/Resource1/NumbersApi.php#L102) |
| Update owned number | PUT | `/numbers/1/numbers/{numberKey}` | [`Numbers\Resource1\NumbersApi::putByNumberKey()`](../src/Api/Numbers/Resource1/NumbersApi.php#L131) |
| Get all number MMS configurations | GET | `/numbers/2/numbers/{numberKey}/mms` | [`Numbers\Resource2\Numbers\ByNumberKey\MmsApi::getByNumberKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/MmsApi.php#L17) |
| Create number MMS configuration | POST | `/numbers/2/numbers/{numberKey}/mms` | [`Numbers\Resource2\Numbers\ByNumberKey\MmsApi::postByNumberKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/MmsApi.php#L48) |
| Delete number MMS configuration | DELETE | `/numbers/2/numbers/{numberKey}/mms/{configurationKey}` | [`Numbers\Resource2\Numbers\ByNumberKey\MmsApi::deleteByNumberKeyAndConfigurationKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/MmsApi.php#L80) |
| Get number MMS configuration | GET | `/numbers/2/numbers/{numberKey}/mms/{configurationKey}` | [`Numbers\Resource2\Numbers\ByNumberKey\MmsApi::getByNumberKeyAndConfigurationKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/MmsApi.php#L107) |
| Update number MMS configuration | PUT | `/numbers/2/numbers/{numberKey}/mms/{configurationKey}` | [`Numbers\Resource2\Numbers\ByNumberKey\MmsApi::putByNumberKeyAndConfigurationKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/MmsApi.php#L136) |
| Get all number configurations | GET | `/numbers/2/numbers/{numberKey}/sms` | [`Numbers\Resource2\Numbers\ByNumberKey\SmsApi::getByNumberKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/SmsApi.php#L17) |
| Create number configuration | POST | `/numbers/2/numbers/{numberKey}/sms` | [`Numbers\Resource2\Numbers\ByNumberKey\SmsApi::postByNumberKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/SmsApi.php#L48) |
| Update number configuration | PUT | `/numbers/2/numbers/{numberKey}/sms` | [`Numbers\Resource2\Numbers\ByNumberKey\SmsApi::putByNumberKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/SmsApi.php#L80) |
| Delete number configuration | DELETE | `/numbers/2/numbers/{numberKey}/sms/{configurationKey}` | [`Numbers\Resource2\Numbers\ByNumberKey\SmsApi::deleteByNumberKeyAndConfigurationKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/SmsApi.php#L112) |
| Get single number configuration | GET | `/numbers/2/numbers/{numberKey}/sms/{configurationKey}` | [`Numbers\Resource2\Numbers\ByNumberKey\SmsApi::getByNumberKeyAndConfigurationKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/SmsApi.php#L139) |
| Delete voice setup on number | DELETE | `/numbers/2/numbers/{numberKey}/voice` | [`Numbers\Resource2\Numbers\ByNumberKey\VoiceApi::deleteByNumberKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/VoiceApi.php#L16) |
| Get voice setup on number | GET | `/numbers/2/numbers/{numberKey}/voice` | [`Numbers\Resource2\Numbers\ByNumberKey\VoiceApi::getByNumberKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/VoiceApi.php#L45) |
| Create voice setup on number | POST | `/numbers/2/numbers/{numberKey}/voice` | [`Numbers\Resource2\Numbers\ByNumberKey\VoiceApi::postByNumberKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/VoiceApi.php#L76) |
| Update voice setup on number | PUT | `/numbers/2/numbers/{numberKey}/voice` | [`Numbers\Resource2\Numbers\ByNumberKey\VoiceApi::putByNumberKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/VoiceApi.php#L108) |
| Delete CNAM | DELETE | `/numbers/2/numbers/{numberKey}/voice/cnam` | [`Numbers\Resource2\Numbers\ByNumberKey\Voice\CnamApi::deleteByNumberKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/Voice/CnamApi.php#L15) |
| Get CNAM | GET | `/numbers/2/numbers/{numberKey}/voice/cnam` | [`Numbers\Resource2\Numbers\ByNumberKey\Voice\CnamApi::getByNumberKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/Voice/CnamApi.php#L44) |
| Create CNAM | POST | `/numbers/2/numbers/{numberKey}/voice/cnam` | [`Numbers\Resource2\Numbers\ByNumberKey\Voice\CnamApi::postByNumberKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/Voice/CnamApi.php#L73) |
| Update CNAM | PUT | `/numbers/2/numbers/{numberKey}/voice/cnam` | [`Numbers\Resource2\Numbers\ByNumberKey\Voice\CnamApi::putByNumberKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/Voice/CnamApi.php#L105) |
| Get CNAM status | GET | `/numbers/2/numbers/{numberKey}/voice/cnam/status` | [`Numbers\Resource2\Numbers\ByNumberKey\Voice\Cnam\StatusApi::getByNumberKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/Voice/Cnam/StatusApi.php#L15) |
| Delete Emergency Service Address | DELETE | `/numbers/2/numbers/{numberKey}/voice/emergency-service` | [`Numbers\Resource2\Numbers\ByNumberKey\Voice\EmergencyServiceApi::deleteByNumberKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/Voice/EmergencyServiceApi.php#L15) |
| Get Emergency Service Address | GET | `/numbers/2/numbers/{numberKey}/voice/emergency-service` | [`Numbers\Resource2\Numbers\ByNumberKey\Voice\EmergencyServiceApi::getByNumberKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/Voice/EmergencyServiceApi.php#L44) |
| Create Emergency Service Address | POST | `/numbers/2/numbers/{numberKey}/voice/emergency-service` | [`Numbers\Resource2\Numbers\ByNumberKey\Voice\EmergencyServiceApi::postByNumberKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/Voice/EmergencyServiceApi.php#L73) |
| Update Emergency Service Address | PUT | `/numbers/2/numbers/{numberKey}/voice/emergency-service` | [`Numbers\Resource2\Numbers\ByNumberKey\Voice\EmergencyServiceApi::putByNumberKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/Voice/EmergencyServiceApi.php#L105) |
| Get Emergency Service Address status | GET | `/numbers/2/numbers/{numberKey}/voice/emergency-service/status` | [`Numbers\Resource2\Numbers\ByNumberKey\Voice\EmergencyService\StatusApi::getByNumberKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/Voice/EmergencyService/StatusApi.php#L15) |
| Validate Emergency Service Address | POST | `/numbers/2/numbers/{numberKey}/voice/emergency-service/validate-address` | [`Numbers\Resource2\Numbers\ByNumberKey\Voice\EmergencyService\ValidateAddressApi::postByNumberKey()`](../src/Api/Numbers/Resource2/Numbers/ByNumberKey/Voice/EmergencyService/ValidateAddressApi.php#L16) |
| Send OMNI failover message | POST | `/omni/1/advanced` | [`Omni\Resource1\AdvancedApi::post()`](../src/Api/Omni/Resource1/AdvancedApi.php#L16) |
| Get OMNI failover message logs | GET | `/omni/1/logs` | [`Omni\Resource1\LogsApi::get()`](../src/Api/Omni/Resource1/LogsApi.php#L16) |
| Get OMNI failover delivery reports | GET | `/omni/1/reports` | [`Omni\Resource1\ReportsApi::get()`](../src/Api/Omni/Resource1/ReportsApi.php#L17) |
| List all OMNI failover scenarios | GET | `/omni/1/scenarios` | [`Omni\Resource1\ScenariosApi::get()`](../src/Api/Omni/Resource1/ScenariosApi.php#L19) |
| Create new OMNI failover scenario | POST | `/omni/1/scenarios` | [`Omni\Resource1\ScenariosApi::post()`](../src/Api/Omni/Resource1/ScenariosApi.php#L51) |
| Get specific OMNI failover scenario | GET | `/omni/1/scenarios/{scenarioKey}` | [`Omni\Resource1\ScenariosApi::getByScenarioKey()`](../src/Api/Omni/Resource1/ScenariosApi.php#L85) |
| Update OMNI failover scenario | PUT | `/omni/1/scenarios/{scenarioKey}` | [`Omni\Resource1\ScenariosApi::putByScenarioKey()`](../src/Api/Omni/Resource1/ScenariosApi.php#L117) |
| Send Open Channel inbound message | POST | `/open-channel/1/messages/inbound` | [`OpenChannel\Resource1\Messages\InboundApi::post()`](../src/Api/OpenChannel/Resource1/Messages/InboundApi.php#L14) |
| Send RCS message | POST | `/ott/rcs/1/message` | [`Ott\Rcs\Resource1\MessageApi::post()`](../src/Api/Ott/Rcs/Resource1/MessageApi.php#L14) |
| Send bulk RCS message | POST | `/ott/rcs/1/message/bulk` | [`Ott\Rcs\Resource1\Message\BulkApi::post()`](../src/Api/Ott/Rcs/Resource1/Message/BulkApi.php#L14) |
| Send RCS template message | POST | `/ott/rcs/1/message/template` | [`Ott\Rcs\Resource1\Message\TemplateApi::post()`](../src/Api/Ott/Rcs/Resource1/Message/TemplateApi.php#L14) |
| Send bulk RCS template message | POST | `/ott/rcs/1/message/template/bulk` | [`Ott\Rcs\Resource1\Message\Template\BulkApi::post()`](../src/Api/Ott/Rcs/Resource1/Message/Template/BulkApi.php#L14) |
| Delete a company | DELETE | `/people/2/companies` | [`People\Resource2\CompaniesApi::delete()`](../src/Api/People/Resource2/CompaniesApi.php#L22) |
| Get a single company or a list of companies | GET | `/people/2/companies` | [`People\Resource2\CompaniesApi::get()`](../src/Api/People/Resource2/CompaniesApi.php#L49) |
| Partial company update | PATCH | `/people/2/companies` | [`People\Resource2\CompaniesApi::patch()`](../src/Api/People/Resource2/CompaniesApi.php#L81) |
| Create a new company | POST | `/people/2/companies` | [`People\Resource2\CompaniesApi::post()`](../src/Api/People/Resource2/CompaniesApi.php#L116) |
| Batch companies delete | DELETE | `/people/2/companies/batch` | [`People\Resource2\Companies\BatchApi::delete()`](../src/Api/People/Resource2/Companies/BatchApi.php#L26) |
| Batch companies update | PATCH | `/people/2/companies/batch` | [`People\Resource2\Companies\BatchApi::patch()`](../src/Api/People/Resource2/Companies/BatchApi.php#L60) |
| Batch companies create | POST | `/people/2/companies/batch` | [`People\Resource2\Companies\BatchApi::post()`](../src/Api/People/Resource2/Companies/BatchApi.php#L93) |
| Remove persons from company batch | DELETE | `/people/2/companies/persons` | [`People\Resource2\Companies\PersonsApi::delete()`](../src/Api/People/Resource2/Companies/PersonsApi.php#L18) |
| Add persons to company batch | PATCH | `/people/2/companies/persons` | [`People\Resource2\Companies\PersonsApi::patch()`](../src/Api/People/Resource2/Companies/PersonsApi.php#L49) |
| Get push device registration | GET | `/people/2/contactInformation/push/{pushRegId}` | [`People\Resource2\ContactInformation\PushApi::getByPushRegId()`](../src/Api/People/Resource2/ContactInformation/PushApi.php#L16) |
| Update push device registration | PATCH | `/people/2/contactInformation/push/{pushRegId}` | [`People\Resource2\ContactInformation\PushApi::patchByPushRegId()`](../src/Api/People/Resource2/ContactInformation/PushApi.php#L47) |
| Depersonalize push instance | POST | `/people/2/contactInformation/push/{pushRegId}/depersonalize` | [`People\Resource2\ContactInformation\Push\ByPushRegId\DepersonalizeApi::postByPushRegId()`](../src/Api/People/Resource2/ContactInformation/Push/ByPushRegId/DepersonalizeApi.php#L15) |
| Personalize push instance | POST | `/people/2/contactInformation/push/{pushRegId}/personalize` | [`People\Resource2\ContactInformation\Push\ByPushRegId\PersonalizeApi::postByPushRegId()`](../src/Api/People/Resource2/ContactInformation/Push/ByPushRegId/PersonalizeApi.php#L19) |
| Get a list of custom attributes | GET | `/people/2/customAttributes` | [`People\Resource2\CustomAttributesApi::get()`](../src/Api/People/Resource2/CustomAttributesApi.php#L22) |
| Create a custom attribute | POST | `/people/2/customAttributes` | [`People\Resource2\CustomAttributesApi::post()`](../src/Api/People/Resource2/CustomAttributesApi.php#L54) |
| Delete a custom attribute | DELETE | `/people/2/customAttributes/{name}` | [`People\Resource2\CustomAttributesApi::deleteByName()`](../src/Api/People/Resource2/CustomAttributesApi.php#L88) |
| Get a single custom attribute | GET | `/people/2/customAttributes/{name}` | [`People\Resource2\CustomAttributesApi::getByName()`](../src/Api/People/Resource2/CustomAttributesApi.php#L120) |
| Append item to custom attribute | POST | `/people/2/customAttributes/{name}/append` | [`People\Resource2\CustomAttributes\ByName\AppendApi::postByName()`](../src/Api/People/Resource2/CustomAttributes/ByName/AppendApi.php#L18) |
| Delete a person | DELETE | `/people/2/persons` | [`People\Resource2\PersonsApi::delete()`](../src/Api/People/Resource2/PersonsApi.php#L24) |
| Get a single person or a list of people | GET | `/people/2/persons` | [`People\Resource2\PersonsApi::get()`](../src/Api/People/Resource2/PersonsApi.php#L51) |
| Partial person update | PATCH | `/people/2/persons` | [`People\Resource2\PersonsApi::patch()`](../src/Api/People/Resource2/PersonsApi.php#L83) |
| Create a new person | POST | `/people/2/persons` | [`People\Resource2\PersonsApi::post()`](../src/Api/People/Resource2/PersonsApi.php#L118) |
| Update a person | PUT | `/people/2/persons` | [`People\Resource2\PersonsApi::put()`](../src/Api/People/Resource2/PersonsApi.php#L152) |
| Batch people delete | DELETE | `/people/2/persons/batch` | [`People\Resource2\Persons\BatchApi::delete()`](../src/Api/People/Resource2/Persons/BatchApi.php#L26) |
| Batch people update | PATCH | `/people/2/persons/batch` | [`People\Resource2\Persons\BatchApi::patch()`](../src/Api/People/Resource2/Persons/BatchApi.php#L60) |
| Batch people create | POST | `/people/2/persons/batch` | [`People\Resource2\Persons\BatchApi::post()`](../src/Api/People/Resource2/Persons/BatchApi.php#L93) |
| Delete contact information from person | DELETE | `/people/2/persons/contactInformation` | [`People\Resource2\Persons\ContactInformationApi::delete()`](../src/Api/People/Resource2/Persons/ContactInformationApi.php#L26) |
| Add contact information to person | PATCH | `/people/2/persons/contactInformation` | [`People\Resource2\Persons\ContactInformationApi::patch()`](../src/Api/People/Resource2/Persons/ContactInformationApi.php#L62) |
| Set contact information to person | PUT | `/people/2/persons/contactInformation` | [`People\Resource2\Persons\ContactInformationApi::put()`](../src/Api/People/Resource2/Persons/ContactInformationApi.php#L98) |
| Match profiles | POST | `/people/2/persons/match` | [`People\Resource2\Persons\MatchModelApi::post()`](../src/Api/People/Resource2/Persons/MatchModelApi.php#L15) |
| Delete lists | DELETE | `/people/2/persons/{personId}/lists` | [`People\Resource2\Persons\ByPersonId\ListsApi::deleteByPersonId()`](../src/Api/People/Resource2/Persons/ByPersonId/ListsApi.php#L17) |
| Get lists | GET | `/people/2/persons/{personId}/lists` | [`People\Resource2\Persons\ByPersonId\ListsApi::getByPersonId()`](../src/Api/People/Resource2/Persons/ByPersonId/ListsApi.php#L46) |
| Update a list | PATCH | `/people/2/persons/{personId}/lists/{listName}` | [`People\Resource2\Persons\ByPersonId\ListsApi::patchByPersonIdAndListName()`](../src/Api/People/Resource2/Persons/ByPersonId/ListsApi.php#L75) |
| Replace a list | PUT | `/people/2/persons/{personId}/lists/{listName}` | [`People\Resource2\Persons\ByPersonId\ListsApi::putByPersonIdAndListName()`](../src/Api/People/Resource2/Persons/ByPersonId/ListsApi.php#L105) |
| Delete items | DELETE | `/people/2/persons/{personId}/lists/{listName}/items` | [`People\Resource2\Persons\ByPersonId\Lists\ByListName\ItemsApi::deleteByPersonIdAndListName()`](../src/Api/People/Resource2/Persons/ByPersonId/Lists/ByListName/ItemsApi.php#L18) |
| Get items | GET | `/people/2/persons/{personId}/lists/{listName}/items` | [`People\Resource2\Persons\ByPersonId\Lists\ByListName\ItemsApi::getByPersonIdAndListName()`](../src/Api/People/Resource2/Persons/ByPersonId/Lists/ByListName/ItemsApi.php#L47) |
| Append items | POST | `/people/2/persons/{personId}/lists/{listName}/items` | [`People\Resource2\Persons\ByPersonId\Lists\ByListName\ItemsApi::postByPersonIdAndListName()`](../src/Api/People/Resource2/Persons/ByPersonId/Lists/ByListName/ItemsApi.php#L76) |
| Update an item | PATCH | `/people/2/persons/{personId}/lists/{listName}/items/{itemId}` | [`People\Resource2\Persons\ByPersonId\Lists\ByListName\ItemsApi::patchByPersonIdAndListNameAndItemId()`](../src/Api/People/Resource2/Persons/ByPersonId/Lists/ByListName/ItemsApi.php#L106) |
| Replace an item | PUT | `/people/2/persons/{personId}/lists/{listName}/items/{itemId}` | [`People\Resource2\Persons\ByPersonId\Lists\ByListName\ItemsApi::putByPersonIdAndListNameAndItemId()`](../src/Api/People/Resource2/Persons/ByPersonId/Lists/ByListName/ItemsApi.php#L136) |
| Get list of tags | GET | `/people/2/tags` | [`People\Resource2\TagsApi::get()`](../src/Api/People/Resource2/TagsApi.php#L22) |
| Create a new tag | POST | `/people/2/tags` | [`People\Resource2\TagsApi::post()`](../src/Api/People/Resource2/TagsApi.php#L54) |
| Delete a tag | DELETE | `/people/2/tags/{name}` | [`People\Resource2\TagsApi::deleteByName()`](../src/Api/People/Resource2/TagsApi.php#L88) |
| Get a tag | GET | `/people/2/tags/{name}` | [`People\Resource2\TagsApi::getByName()`](../src/Api/People/Resource2/TagsApi.php#L120) |
| Remove tag from people batch | DELETE | `/people/2/tags/{name}/persons` | [`People\Resource2\Tags\ByName\PersonsApi::deleteByName()`](../src/Api/People/Resource2/Tags/ByName/PersonsApi.php#L19) |
| Add tag to people batch | PATCH | `/people/2/tags/{name}/persons` | [`People\Resource2\Tags\ByName\PersonsApi::patchByName()`](../src/Api/People/Resource2/Tags/ByName/PersonsApi.php#L55) |
| Batch Send Events | POST | `/people/3/events` | [`People\Resource3\EventsApi::post()`](../src/Api/People/Resource3/EventsApi.php#L15) |
| Delete lists | DELETE | `/people/3/lists` | [`People\Resource3\ListsApi::delete()`](../src/Api/People/Resource3/ListsApi.php#L17) |
| Get lists | GET | `/people/3/lists` | [`People\Resource3\ListsApi::get()`](../src/Api/People/Resource3/ListsApi.php#L44) |
| Update a list | PATCH | `/people/3/lists/{listName}` | [`People\Resource3\ListsApi::patchByListName()`](../src/Api/People/Resource3/ListsApi.php#L71) |
| Replace a list | PUT | `/people/3/lists/{listName}` | [`People\Resource3\ListsApi::putByListName()`](../src/Api/People/Resource3/ListsApi.php#L103) |
| Delete items | DELETE | `/people/3/lists/{listName}/items` | [`People\Resource3\Lists\ByListName\ItemsApi::deleteByListName()`](../src/Api/People/Resource3/Lists/ByListName/ItemsApi.php#L19) |
| Get items | GET | `/people/3/lists/{listName}/items` | [`People\Resource3\Lists\ByListName\ItemsApi::getByListName()`](../src/Api/People/Resource3/Lists/ByListName/ItemsApi.php#L48) |
| Append items | POST | `/people/3/lists/{listName}/items` | [`People\Resource3\Lists\ByListName\ItemsApi::postByListName()`](../src/Api/People/Resource3/Lists/ByListName/ItemsApi.php#L77) |
| Update an item | PATCH | `/people/3/lists/{listName}/items/{itemId}` | [`People\Resource3\Lists\ByListName\ItemsApi::patchByListNameAndItemId()`](../src/Api/People/Resource3/Lists/ByListName/ItemsApi.php#L109) |
| Replace an item | PUT | `/people/3/lists/{listName}/items/{itemId}` | [`People\Resource3\Lists\ByListName\ItemsApi::putByListNameAndItemId()`](../src/Api/People/Resource3/Lists/ByListName/ItemsApi.php#L141) |
| Batch merge profiles | POST | `/people/3/persons/merge` | [`People\Resource3\Persons\MergeApi::post()`](../src/Api/People/Resource3/Persons/MergeApi.php#L15) |
| Batch partial people upsert | PATCH | `/people/3/persons/upsert` | [`People\Resource3\Persons\UpsertApi::patch()`](../src/Api/People/Resource3/Persons/UpsertApi.php#L16) |
| Batch full people upsert | PUT | `/people/3/persons/upsert` | [`People\Resource3\Persons\UpsertApi::put()`](../src/Api/People/Resource3/Persons/UpsertApi.php#L46) |
| Get a list of segments | GET | `/people/3/segments` | [`People\Resource3\SegmentsApi::get()`](../src/Api/People/Resource3/SegmentsApi.php#L16) |
| Create a segment | POST | `/people/3/segments` | [`People\Resource3\SegmentsApi::post()`](../src/Api/People/Resource3/SegmentsApi.php#L45) |
| Delete a segment | DELETE | `/people/3/segments/{segmentId}` | [`People\Resource3\SegmentsApi::deleteBySegmentId()`](../src/Api/People/Resource3/SegmentsApi.php#L75) |
| Get a segment | GET | `/people/3/segments/{segmentId}` | [`People\Resource3\SegmentsApi::getBySegmentId()`](../src/Api/People/Resource3/SegmentsApi.php#L102) |
| Update a segment | PUT | `/people/3/segments/{segmentId}` | [`People\Resource3\SegmentsApi::putBySegmentId()`](../src/Api/People/Resource3/SegmentsApi.php#L131) |
| Get persons in a segment | GET | `/people/3/segments/{segmentId}/persons` | [`People\Resource3\Segments\BySegmentId\PersonsApi::getBySegmentId()`](../src/Api/People/Resource3/Segments/BySegmentId/PersonsApi.php#L16) |
| Submit event export request | POST | `/peopleevents/1/export` | [`Peopleevents\Resource1\ExportApi::post()`](../src/Api/Peopleevents/Resource1/ExportApi.php#L15) |
| Get list of event definitions | GET | `/peopleevents/1/export/definitions` | [`Peopleevents\Resource1\Export\DefinitionsApi::get()`](../src/Api/Peopleevents/Resource1/Export/DefinitionsApi.php#L14) |
| Check status of event export request | GET | `/peopleevents/1/export/status/{requestId}` | [`Peopleevents\Resource1\Export\StatusApi::getByRequestId()`](../src/Api/Peopleevents/Resource1/Export/StatusApi.php#L15) |
| Asynchronous cancellation of an event export request | DELETE | `/peopleevents/1/export/{requestId}` | [`Peopleevents\Resource1\ExportApi::deleteByRequestId()`](../src/Api/Peopleevents/Resource1/ExportApi.php#L45) |
| List Event Definitions | GET | `/peopleevents/2/definitions` | [`Peopleevents\Resource2\DefinitionsApi::get()`](../src/Api/Peopleevents/Resource2/DefinitionsApi.php#L21) |
| Create Event Definition | POST | `/peopleevents/2/definitions` | [`Peopleevents\Resource2\DefinitionsApi::post()`](../src/Api/Peopleevents/Resource2/DefinitionsApi.php#L53) |
| Get Event Definition | GET | `/peopleevents/2/definitions/{definitionId}` | [`Peopleevents\Resource2\DefinitionsApi::getByDefinitionId()`](../src/Api/Peopleevents/Resource2/DefinitionsApi.php#L87) |
| Update Event Definition | POST | `/peopleevents/2/definitions/{definitionId}` | [`Peopleevents\Resource2\DefinitionsApi::postByDefinitionId()`](../src/Api/Peopleevents/Resource2/DefinitionsApi.php#L119) |
| Send Event | POST | `/peopleevents/2/persons/{personId}/definitions/{definitionId}/events` | [`Peopleevents\Resource2\Persons\ByPersonId\Definitions\ByDefinitionId\EventsApi::postByPersonIdAndDefinitionId()`](../src/Api/Peopleevents/Resource2/Persons/ByPersonId/Definitions/ByDefinitionId/EventsApi.php#L18) |
| Delete blocklists | DELETE | `/platform/1/blocklists` | [`Platform\Resource1\BlocklistsApi::delete()`](../src/Api/Platform/Resource1/BlocklistsApi.php#L15) |
| Get all blocklists | GET | `/platform/1/blocklists` | [`Platform\Resource1\BlocklistsApi::get()`](../src/Api/Platform/Resource1/BlocklistsApi.php#L43) |
| Create blocklists | POST | `/platform/1/blocklists` | [`Platform\Resource1\BlocklistsApi::post()`](../src/Api/Platform/Resource1/BlocklistsApi.php#L72) |
| Get OpenAPI Specification | GET | `/platform/1/openapi` | [`Platform\Resource1\OpenapiApi::get()`](../src/Api/Platform/Resource1/OpenapiApi.php#L16) |
| Get a list of available products | GET | `/platform/1/openapi/available-products` | [`Platform\Resource1\Openapi\AvailableProductsApi::get()`](../src/Api/Platform/Resource1/Openapi/AvailableProductsApi.php#L14) |
| Get OpenAPI Specification for a specific product | GET | `/platform/1/openapi/{product}` | [`Platform\Resource1\OpenapiApi::getByProduct()`](../src/Api/Platform/Resource1/OpenapiApi.php#L30) |
| Get applications | GET | `/provisioning/1/applications` | [`Provisioning\Resource1\ApplicationsApi::get()`](../src/Api/Provisioning/Resource1/ApplicationsApi.php#L17) |
| Create application | POST | `/provisioning/1/applications` | [`Provisioning\Resource1\ApplicationsApi::post()`](../src/Api/Provisioning/Resource1/ApplicationsApi.php#L46) |
| Delete application | DELETE | `/provisioning/1/applications/{applicationId}` | [`Provisioning\Resource1\ApplicationsApi::deleteByApplicationId()`](../src/Api/Provisioning/Resource1/ApplicationsApi.php#L74) |
| Get application | GET | `/provisioning/1/applications/{applicationId}` | [`Provisioning\Resource1\ApplicationsApi::getByApplicationId()`](../src/Api/Provisioning/Resource1/ApplicationsApi.php#L103) |
| Modify application | PUT | `/provisioning/1/applications/{applicationId}` | [`Provisioning\Resource1\ApplicationsApi::putByApplicationId()`](../src/Api/Provisioning/Resource1/ApplicationsApi.php#L132) |
| Delete resource association | DELETE | `/provisioning/1/associations` | [`Provisioning\Resource1\AssociationsApi::delete()`](../src/Api/Provisioning/Resource1/AssociationsApi.php#L15) |
| Get resource associations | GET | `/provisioning/1/associations` | [`Provisioning\Resource1\AssociationsApi::get()`](../src/Api/Provisioning/Resource1/AssociationsApi.php#L43) |
| Create resource association | POST | `/provisioning/1/associations` | [`Provisioning\Resource1\AssociationsApi::post()`](../src/Api/Provisioning/Resource1/AssociationsApi.php#L72) |
| Get resource association | GET | `/provisioning/1/associations/single` | [`Provisioning\Resource1\Associations\SingleApi::get()`](../src/Api/Provisioning/Resource1/Associations/SingleApi.php#L15) |
| Get entities | GET | `/provisioning/1/entities` | [`Provisioning\Resource1\EntitiesApi::get()`](../src/Api/Provisioning/Resource1/EntitiesApi.php#L17) |
| Create entity | POST | `/provisioning/1/entities` | [`Provisioning\Resource1\EntitiesApi::post()`](../src/Api/Provisioning/Resource1/EntitiesApi.php#L46) |
| Delete entity | DELETE | `/provisioning/1/entities/{entityId}` | [`Provisioning\Resource1\EntitiesApi::deleteByEntityId()`](../src/Api/Provisioning/Resource1/EntitiesApi.php#L74) |
| Get entity | GET | `/provisioning/1/entities/{entityId}` | [`Provisioning\Resource1\EntitiesApi::getByEntityId()`](../src/Api/Provisioning/Resource1/EntitiesApi.php#L103) |
| Modify entity | PUT | `/provisioning/1/entities/{entityId}` | [`Provisioning\Resource1\EntitiesApi::putByEntityId()`](../src/Api/Provisioning/Resource1/EntitiesApi.php#L132) |
| Get sending strategies | GET | `/provisioning/2/sending-strategies` | [`Provisioning\Resource2\SendingStrategiesApi::get()`](../src/Api/Provisioning/Resource2/SendingStrategiesApi.php#L17) |
| Create sending strategy | POST | `/provisioning/2/sending-strategies` | [`Provisioning\Resource2\SendingStrategiesApi::post()`](../src/Api/Provisioning/Resource2/SendingStrategiesApi.php#L46) |
| Delete sending strategy by sending strategy id | DELETE | `/provisioning/2/sending-strategies/{sendingStrategyId}` | [`Provisioning\Resource2\SendingStrategiesApi::deleteBySendingStrategyId()`](../src/Api/Provisioning/Resource2/SendingStrategiesApi.php#L76) |
| Get push applications | GET | `/push/1/applications` | [`Push\Resource1\ApplicationsApi::get()`](../src/Api/Push/Resource1/ApplicationsApi.php#L17) |
| Get push Application by applicationCode | GET | `/push/1/applications/{applicationCode}` | [`Push\Resource1\ApplicationsApi::getByApplicationCode()`](../src/Api/Push/Resource1/ApplicationsApi.php#L44) |
| List all configurations | GET | `/push/1/applications/{applicationCode}/configurations` | [`Push\Resource1\Applications\ByApplicationCode\ConfigurationsApi::getByApplicationCode()`](../src/Api/Push/Resource1/Applications/ByApplicationCode/ConfigurationsApi.php#L16) |
| Create a new configuration | POST | `/push/1/applications/{applicationCode}/configurations` | [`Push\Resource1\Applications\ByApplicationCode\ConfigurationsApi::postByApplicationCode()`](../src/Api/Push/Resource1/Applications/ByApplicationCode/ConfigurationsApi.php#L45) |
| Delete the configuration | DELETE | `/push/1/applications/{applicationCode}/configurations/{configurationKey}` | [`Push\Resource1\Applications\ByApplicationCode\ConfigurationsApi::deleteByApplicationCodeAndConfigurationKey()`](../src/Api/Push/Resource1/Applications/ByApplicationCode/ConfigurationsApi.php#L74) |
| Get a single configuration | GET | `/push/1/applications/{applicationCode}/configurations/{configurationKey}` | [`Push\Resource1\Applications\ByApplicationCode\ConfigurationsApi::getByApplicationCodeAndConfigurationKey()`](../src/Api/Push/Resource1/Applications/ByApplicationCode/ConfigurationsApi.php#L101) |
| List all actions | GET | `/push/1/applications/{applicationCode}/configurations/{configurationKey}/actions` | [`Push\Resource1\Applications\ByApplicationCode\Configurations\ByConfigurationKey\ActionsApi::getByApplicationCodeAndConfigurationKey()`](../src/Api/Push/Resource1/Applications/ByApplicationCode/Configurations/ByConfigurationKey/ActionsApi.php#L17) |
| Create new action | POST | `/push/1/applications/{applicationCode}/configurations/{configurationKey}/actions` | [`Push\Resource1\Applications\ByApplicationCode\Configurations\ByConfigurationKey\ActionsApi::postByApplicationCodeAndConfigurationKey()`](../src/Api/Push/Resource1/Applications/ByApplicationCode/Configurations/ByConfigurationKey/ActionsApi.php#L46) |
| Delete action | DELETE | `/push/1/applications/{applicationCode}/configurations/{configurationKey}/actions/{actionKey}` | [`Push\Resource1\Applications\ByApplicationCode\Configurations\ByConfigurationKey\ActionsApi::deleteByApplicationCodeAndConfigurationKeyAndActionKey()`](../src/Api/Push/Resource1/Applications/ByApplicationCode/Configurations/ByConfigurationKey/ActionsApi.php#L78) |
| Delete Push Inbox messages | DELETE | `/push/1/inbox/messages` | [`Push\Resource1\Inbox\MessagesApi::delete()`](../src/Api/Push/Resource1/Inbox/MessagesApi.php#L15) |
| Receive MO Push messages | GET | `/push/1/inbox/reports` | [`Push\Resource1\Inbox\ReportsApi::get()`](../src/Api/Push/Resource1/Inbox/ReportsApi.php#L15) |
| Get Push reports | GET | `/push/1/reports` | [`Push\Resource1\ReportsApi::get()`](../src/Api/Push/Resource1/ReportsApi.php#L16) |
| Get Push statistics | GET | `/push/1/statistics` | [`Push\Resource1\StatisticsApi::get()`](../src/Api/Push/Resource1/StatisticsApi.php#L15) |
| Delete Push Inbox message for a specific user | DELETE | `/push/1/user/{externalUserId}/inbox/messages` | [`Push\Resource1\User\ByExternalUserId\Inbox\MessagesApi::deleteByExternalUserId()`](../src/Api/Push/Resource1/User/ByExternalUserId/Inbox/MessagesApi.php#L16) |
| Send multiple Push notifications | POST | `/push/2/message/multi` | [`Push\Resource2\Message\MultiApi::post()`](../src/Api/Push/Resource2/Message/MultiApi.php#L14) |
| Send single Push notification | POST | `/push/2/message/single` | [`Push\Resource2\Message\SingleApi::post()`](../src/Api/Push/Resource2/Message/SingleApi.php#L14) |
| Get Push message logs | GET | `/push/3/logs` | [`Push\Resource3\LogsApi::get()`](../src/Api/Push/Resource3/LogsApi.php#L15) |
| Send Push notifications | POST | `/push/3/messages` | [`Push\Resource3\MessagesApi::post()`](../src/Api/Push/Resource3/MessagesApi.php#L14) |
| Get Push delivery reports | GET | `/push/3/reports` | [`Push\Resource3\ReportsApi::get()`](../src/Api/Push/Resource3/ReportsApi.php#L16) |
| Send RCS events | POST | `/rcs/1/events` | [`Rcs\Resource1\EventsApi::post()`](../src/Api/Rcs/Resource1/EventsApi.php#L15) |
| Get RCS senders | GET | `/rcs/1/senders` | [`Rcs\Resource1\SendersApi::get()`](../src/Api/Rcs/Resource1/SendersApi.php#L19) |
| Create an RCS sender | POST | `/rcs/1/senders` | [`Rcs\Resource1\SendersApi::post()`](../src/Api/Rcs/Resource1/SendersApi.php#L48) |
| Get RCS available providers | GET | `/rcs/1/senders/providers` | [`Rcs\Resource1\Senders\ProvidersApi::get()`](../src/Api/Rcs/Resource1/Senders/ProvidersApi.php#L15) |
| Get RCS sender | GET | `/rcs/1/senders/{senderName}` | [`Rcs\Resource1\SendersApi::getBySenderName()`](../src/Api/Rcs/Resource1/SendersApi.php#L78) |
| Update an RCS sender | PUT | `/rcs/1/senders/{senderName}` | [`Rcs\Resource1\SendersApi::putBySenderName()`](../src/Api/Rcs/Resource1/SendersApi.php#L107) |
| Get RCS sender launch status | GET | `/rcs/1/senders/{senderName}/launch-status` | [`Rcs\Resource1\Senders\BySenderName\LaunchStatusApi::getBySenderName()`](../src/Api/Rcs/Resource1/Senders/BySenderName/LaunchStatusApi.php#L15) |
| Update RCS sender platform parameters | PATCH | `/rcs/1/senders/{senderName}/platform-parameters` | [`Rcs\Resource1\Senders\BySenderName\PlatformParametersApi::patchBySenderName()`](../src/Api/Rcs/Resource1/Senders/BySenderName/PlatformParametersApi.php#L15) |
| Get RCS test numbers | GET | `/rcs/1/senders/{senderName}/test-numbers` | [`Rcs\Resource1\Senders\BySenderName\TestNumbersApi::getBySenderName()`](../src/Api/Rcs/Resource1/Senders/BySenderName/TestNumbersApi.php#L20) |
| Add RCS test number | POST | `/rcs/1/senders/{senderName}/test-numbers` | [`Rcs\Resource1\Senders\BySenderName\TestNumbersApi::postBySenderName()`](../src/Api/Rcs/Resource1/Senders/BySenderName/TestNumbersApi.php#L51) |
| Get RCS test number | GET | `/rcs/1/senders/{senderName}/test-numbers/{testNumber}` | [`Rcs\Resource1\Senders\BySenderName\TestNumbersApi::getBySenderNameAndTestNumber()`](../src/Api/Rcs/Resource1/Senders/BySenderName/TestNumbersApi.php#L83) |
| Update primary flag of RCS test number | PATCH | `/rcs/1/senders/{senderName}/test-numbers/{testNumber}` | [`Rcs\Resource1\Senders\BySenderName\TestNumbersApi::patchBySenderNameAndTestNumber()`](../src/Api/Rcs/Resource1/Senders/BySenderName/TestNumbersApi.php#L112) |
| Refresh RCS test number | PUT | `/rcs/1/senders/{senderName}/test-numbers/{testNumber}/refresh` | [`Rcs\Resource1\Senders\BySenderName\TestNumbers\ByTestNumber\RefreshApi::putBySenderNameAndTestNumber()`](../src/Api/Rcs/Resource1/Senders/BySenderName/TestNumbers/ByTestNumber/RefreshApi.php#L15) |
| Get RCS templates | GET | `/rcs/1/senders/{sender}/templates` | [`Rcs\Resource1\Senders\BySender\TemplatesApi::getBySender()`](../src/Api/Rcs/Resource1/Senders/BySender/TemplatesApi.php#L21) |
| Create an RCS template | POST | `/rcs/1/senders/{sender}/templates` | [`Rcs\Resource1\Senders\BySender\TemplatesApi::postBySender()`](../src/Api/Rcs/Resource1/Senders/BySender/TemplatesApi.php#L52) |
| Delete an RCS template | DELETE | `/rcs/1/senders/{sender}/templates/{templateName}` | [`Rcs\Resource1\Senders\BySender\TemplatesApi::deleteBySenderAndTemplateName()`](../src/Api/Rcs/Resource1/Senders/BySender/TemplatesApi.php#L84) |
| Get RCS template | GET | `/rcs/1/senders/{sender}/templates/{templateName}` | [`Rcs\Resource1\Senders\BySender\TemplatesApi::getBySenderAndTemplateName()`](../src/Api/Rcs/Resource1/Senders/BySender/TemplatesApi.php#L111) |
| Create an RCS template | POST | `/rcs/1/senders/{sender}/templates/{templateName}` | [`Rcs\Resource1\Senders\BySender\TemplatesApi::postBySenderAndTemplateName()`](../src/Api/Rcs/Resource1/Senders/BySender/TemplatesApi.php#L140) |
| Edit an RCS template | PUT | `/rcs/1/senders/{sender}/templates/{templateName}` | [`Rcs\Resource1\Senders\BySender\TemplatesApi::putBySenderAndTemplateName()`](../src/Api/Rcs/Resource1/Senders/BySender/TemplatesApi.php#L172) |
| Register an RCS template | PATCH | `/rcs/1/senders/{sender}/templates/{templateName}/register` | [`Rcs\Resource1\Senders\BySender\Templates\ByTemplateName\RegisterApi::patchBySenderAndTemplateName()`](../src/Api/Rcs/Resource1/Senders/BySender/Templates/ByTemplateName/RegisterApi.php#L15) |
| Get RCS template status | GET | `/rcs/1/senders/{sender}/templates/{templateName}/status` | [`Rcs\Resource1\Senders\BySender\Templates\ByTemplateName\StatusApi::getBySenderAndTemplateName()`](../src/Api/Rcs/Resource1/Senders/BySender/Templates/ByTemplateName/StatusApi.php#L15) |
| Get RCS template providers | GET | `/rcs/1/templates/template-providers` | [`Rcs\Resource1\Templates\TemplateProvidersApi::get()`](../src/Api/Rcs/Resource1/Templates/TemplateProvidersApi.php#L15) |
| Check RCS capability (async) | POST | `/rcs/2/capability-check/notify` | [`Rcs\Resource2\CapabilityCheck\NotifyApi::post()`](../src/Api/Rcs/Resource2/CapabilityCheck/NotifyApi.php#L16) |
| Check RCS capability | POST | `/rcs/2/capability-check/query` | [`Rcs\Resource2\CapabilityCheck\QueryApi::post()`](../src/Api/Rcs/Resource2/CapabilityCheck/QueryApi.php#L16) |
| Get RCS message logs | GET | `/rcs/2/logs` | [`Rcs\Resource2\LogsApi::get()`](../src/Api/Rcs/Resource2/LogsApi.php#L15) |
| Send RCS messages | POST | `/rcs/2/messages` | [`Rcs\Resource2\MessagesApi::post()`](../src/Api/Rcs/Resource2/MessagesApi.php#L15) |
| Get RCS delivery reports | GET | `/rcs/2/reports` | [`Rcs\Resource2\ReportsApi::get()`](../src/Api/Rcs/Resource2/ReportsApi.php#L16) |
| Get inbound configurations | GET | `/resource-management/1/inbound-message-configurations` | [`ResourceManagement\Resource1\InboundMessageConfigurationsApi::get()`](../src/Api/ResourceManagement/Resource1/InboundMessageConfigurationsApi.php#L24) |
| Manage inbound configuration | POST | `/resource-management/1/inbound-message-configurations` | [`ResourceManagement\Resource1\InboundMessageConfigurationsApi::post()`](../src/Api/ResourceManagement/Resource1/InboundMessageConfigurationsApi.php#L53) |
| Delete inbound configuration | DELETE | `/resource-management/1/inbound-message-configurations/{configurationKey}` | [`ResourceManagement\Resource1\InboundMessageConfigurationsApi::deleteByConfigurationKey()`](../src/Api/ResourceManagement/Resource1/InboundMessageConfigurationsApi.php#L83) |
| Lookup coverage for a resource | POST | `/resources/1/coverage-lookup` | [`Resources\Resource1\CoverageLookupApi::post()`](../src/Api/Resources/Resource1/CoverageLookupApi.php#L18) |
| Upload document | POST | `/resources/1/documents` | [`Resources\Resource1\DocumentsApi::post()`](../src/Api/Resources/Resource1/DocumentsApi.php#L24) |
| Delete document | DELETE | `/resources/1/documents/{documentId}` | [`Resources\Resource1\DocumentsApi::deleteByDocumentId()`](../src/Api/Resources/Resource1/DocumentsApi.php#L56) |
| Download document | GET | `/resources/1/documents/{documentId}` | [`Resources\Resource1\DocumentsApi::getByDocumentId()`](../src/Api/Resources/Resource1/DocumentsApi.php#L87) |
| Get feedback errors | GET | `/resources/1/feedback-errors` | [`Resources\Resource1\FeedbackErrorsApi::get()`](../src/Api/Resources/Resource1/FeedbackErrorsApi.php#L14) |
| Get resource requests | GET | `/resources/1/requests` | [`Resources\Resource1\RequestsApi::get()`](../src/Api/Resources/Resource1/RequestsApi.php#L21) |
| Submit resource request | POST | `/resources/1/requests` | [`Resources\Resource1\RequestsApi::post()`](../src/Api/Resources/Resource1/RequestsApi.php#L50) |
| Get resource request | GET | `/resources/1/requests/{id}` | [`Resources\Resource1\RequestsApi::getById()`](../src/Api/Resources/Resource1/RequestsApi.php#L80) |
| Update resource request | PATCH | `/resources/1/requests/{id}` | [`Resources\Resource1\RequestsApi::patchById()`](../src/Api/Resources/Resource1/RequestsApi.php#L109) |
| Cancel resource request | POST | `/resources/1/requests/{id}/cancel` | [`Resources\Resource1\Requests\ById\CancelApi::postById()`](../src/Api/Resources/Resource1/Requests/ById/CancelApi.php#L14) |
| Get resource request requirements | GET | `/resources/1/requests/{id}/requirements` | [`Resources\Resource1\Requests\ById\RequirementsApi::getById()`](../src/Api/Resources/Resource1/Requests/ById/RequirementsApi.php#L15) |
| Get resource requirements | POST | `/resources/1/requirements-lookup` | [`Resources\Resource1\RequirementsLookupApi::post()`](../src/Api/Resources/Resource1/RequirementsLookupApi.php#L17) |
| Search resources | POST | `/resources/1/resources` | [`Resources\Resource1\ResourcesApi::post()`](../src/Api/Resources/Resource1/ResourcesApi.php#L18) |
| Get SaaS request status | GET | `/saas/1/request/{requestId}/status` | [`Saas\Resource1\Request\ByRequestId\StatusApi::getByRequestId()`](../src/Api/Saas/Resource1/Request/ByRequestId/StatusApi.php#L15) |
| Import SaaS resource | POST | `/saas/1/{resourceType}/import` | [`Saas\Resource1\ByResourceType\ImportApi::postByResourceType()`](../src/Api/Saas/Resource1/ByResourceType/ImportApi.php#L16) |
| Export SaaS resource | GET | `/saas/1/{resourceType}/{resourceId}/export` | [`Saas\Resource1\ByResourceType\ByResourceId\ExportApi::getByResourceTypeAndResourceId()`](../src/Api/Saas/Resource1/ByResourceType/ByResourceId/ExportApi.php#L22) |
| Share SaaS resource | POST | `/saas/1/{resourceType}/{resourceId}/share` | [`Saas\Resource1\ByResourceType\ByResourceId\ShareApi::postByResourceTypeAndResourceId()`](../src/Api/Saas/Resource1/ByResourceType/ByResourceId/ShareApi.php#L15) |
| Get all sub accounts with filter | GET | `/settings/1/accounts` | [`Settings\Resource1\AccountsApi::get()`](../src/Api/Settings/Resource1/AccountsApi.php#L16) |
| Update account | PUT | `/settings/1/accounts/{accountKey}` | [`Settings\Resource1\AccountsApi::putByAccountKey()`](../src/Api/Settings/Resource1/AccountsApi.php#L45) |
| Get API keys by filter | GET | `/settings/1/accounts/{accountKey}/api-keys` | [`Settings\Resource1\Accounts\ByAccountKey\ApiKeysApi::getByAccountKey()`](../src/Api/Settings/Resource1/Accounts/ByAccountKey/ApiKeysApi.php#L17) |
| Create API key | POST | `/settings/1/accounts/{accountKey}/api-keys` | [`Settings\Resource1\Accounts\ByAccountKey\ApiKeysApi::postByAccountKey()`](../src/Api/Settings/Resource1/Accounts/ByAccountKey/ApiKeysApi.php#L45) |
| Get API key | GET | `/settings/1/accounts/{accountKey}/api-keys/{key}` | [`Settings\Resource1\Accounts\ByAccountKey\ApiKeysApi::getByAccountKeyAndKey()`](../src/Api/Settings/Resource1/Accounts/ByAccountKey/ApiKeysApi.php#L74) |
| Update API key | PUT | `/settings/1/accounts/{accountKey}/api-keys/{key}` | [`Settings\Resource1\Accounts\ByAccountKey\ApiKeysApi::putByAccountKeyAndKey()`](../src/Api/Settings/Resource1/Accounts/ByAccountKey/ApiKeysApi.php#L100) |
| Get API keys by filter | GET | `/settings/2/api-keys` | [`Settings\Resource2\ApiKeysApi::get()`](../src/Api/Settings/Resource2/ApiKeysApi.php#L17) |
| Create API key | POST | `/settings/2/api-keys` | [`Settings\Resource2\ApiKeysApi::post()`](../src/Api/Settings/Resource2/ApiKeysApi.php#L43) |
| Get API key | GET | `/settings/2/api-keys/{apiKeyId}` | [`Settings\Resource2\ApiKeysApi::getByApiKeyId()`](../src/Api/Settings/Resource2/ApiKeysApi.php#L70) |
| Update API key | PUT | `/settings/2/api-keys/{apiKeyId}` | [`Settings\Resource2\ApiKeysApi::putByApiKeyId()`](../src/Api/Settings/Resource2/ApiKeysApi.php#L96) |
| Remove phone numbers from a list | DELETE | `/signals/1/trusted-msisdns` | [`Signals\Resource1\TrustedMsisdnsApi::delete()`](../src/Api/Signals/Resource1/TrustedMsisdnsApi.php#L13) |
| Add phone numbers to a list | POST | `/signals/1/trusted-msisdns` | [`Signals\Resource1\TrustedMsisdnsApi::post()`](../src/Api/Signals/Resource1/TrustedMsisdnsApi.php#L41) |
| Check for phone numbers on a list | GET | `/signals/1/trusted-msisdns/{msisdn}/check` | [`Signals\Resource1\TrustedMsisdns\ByMsisdn\CheckApi::getByMsisdn()`](../src/Api/Signals/Resource1/TrustedMsisdns/ByMsisdn/CheckApi.php#L15) |
| List blocking configs | GET | `/signals/2/configs/blocking` | [`Signals\Resource2\Configs\BlockingApi::get()`](../src/Api/Signals/Resource2/Configs/BlockingApi.php#L18) |
| Update blocking configs | PATCH | `/signals/2/configs/blocking` | [`Signals\Resource2\Configs\BlockingApi::patch()`](../src/Api/Signals/Resource2/Configs/BlockingApi.php#L47) |
| Create blocking configs | POST | `/signals/2/configs/blocking` | [`Signals\Resource2\Configs\BlockingApi::post()`](../src/Api/Signals/Resource2/Configs/BlockingApi.php#L77) |
| Delete daily limits | DELETE | `/signals/2/configs/blocking/{configId}/daily-limits` | [`Signals\Resource2\Configs\Blocking\ByConfigId\DailyLimitsApi::deleteByConfigId()`](../src/Api/Signals/Resource2/Configs/Blocking/ByConfigId/DailyLimitsApi.php#L19) |
| List daily limits | GET | `/signals/2/configs/blocking/{configId}/daily-limits` | [`Signals\Resource2\Configs\Blocking\ByConfigId\DailyLimitsApi::getByConfigId()`](../src/Api/Signals/Resource2/Configs/Blocking/ByConfigId/DailyLimitsApi.php#L51) |
| Update daily limits | PATCH | `/signals/2/configs/blocking/{configId}/daily-limits` | [`Signals\Resource2\Configs\Blocking\ByConfigId\DailyLimitsApi::patchByConfigId()`](../src/Api/Signals/Resource2/Configs/Blocking/ByConfigId/DailyLimitsApi.php#L82) |
| Create daily limits | POST | `/signals/2/configs/blocking/{configId}/daily-limits` | [`Signals\Resource2\Configs\Blocking\ByConfigId\DailyLimitsApi::postByConfigId()`](../src/Api/Signals/Resource2/Configs/Blocking/ByConfigId/DailyLimitsApi.php#L114) |
| Delete country-level blocking overrides | DELETE | `/signals/2/configs/blocking/{configId}/overrides` | [`Signals\Resource2\Configs\Blocking\ByConfigId\OverridesApi::deleteByConfigId()`](../src/Api/Signals/Resource2/Configs/Blocking/ByConfigId/OverridesApi.php#L19) |
| List country-level blocking overrides | GET | `/signals/2/configs/blocking/{configId}/overrides` | [`Signals\Resource2\Configs\Blocking\ByConfigId\OverridesApi::getByConfigId()`](../src/Api/Signals/Resource2/Configs/Blocking/ByConfigId/OverridesApi.php#L51) |
| Update country-level blocking overrides | PATCH | `/signals/2/configs/blocking/{configId}/overrides` | [`Signals\Resource2\Configs\Blocking\ByConfigId\OverridesApi::patchByConfigId()`](../src/Api/Signals/Resource2/Configs/Blocking/ByConfigId/OverridesApi.php#L82) |
| Create country-level blocking overrides | POST | `/signals/2/configs/blocking/{configId}/overrides` | [`Signals\Resource2\Configs\Blocking\ByConfigId\OverridesApi::postByConfigId()`](../src/Api/Signals/Resource2/Configs/Blocking/ByConfigId/OverridesApi.php#L114) |
| Remove trusted phone numbers | DELETE | `/signals/2/configs/blocking/{configId}/trusted-numbers` | [`Signals\Resource2\Configs\Blocking\ByConfigId\TrustedNumbersApi::deleteByConfigId()`](../src/Api/Signals/Resource2/Configs/Blocking/ByConfigId/TrustedNumbersApi.php#L18) |
| Add trusted phone numbers | POST | `/signals/2/configs/blocking/{configId}/trusted-numbers` | [`Signals\Resource2\Configs\Blocking\ByConfigId\TrustedNumbersApi::postByConfigId()`](../src/Api/Signals/Resource2/Configs/Blocking/ByConfigId/TrustedNumbersApi.php#L50) |
| Check if a phone number is trusted | GET | `/signals/2/configs/blocking/{configId}/trusted-numbers/{phoneNumber}` | [`Signals\Resource2\Configs\Blocking\ByConfigId\TrustedNumbersApi::getByConfigIdAndPhoneNumber()`](../src/Api/Signals/Resource2/Configs/Blocking/ByConfigId/TrustedNumbersApi.php#L82) |
| Get scheduled SMS messages | GET | `/sms/1/bulks` | [`Sms\Resource1\BulksApi::get()`](../src/Api/Sms/Resource1/BulksApi.php#L18) |
| Reschedule SMS messages | PUT | `/sms/1/bulks` | [`Sms\Resource1\BulksApi::put()`](../src/Api/Sms/Resource1/BulksApi.php#L50) |
| Get scheduled SMS messages status | GET | `/sms/1/bulks/status` | [`Sms\Resource1\Bulks\StatusApi::get()`](../src/Api/Sms/Resource1/Bulks/StatusApi.php#L18) |
| Update scheduled SMS messages status | PUT | `/sms/1/bulks/status` | [`Sms\Resource1\Bulks\StatusApi::put()`](../src/Api/Sms/Resource1/Bulks/StatusApi.php#L50) |
| Get inbound SMS messages | GET | `/sms/1/inbox/reports` | [`Sms\Resource1\Inbox\ReportsApi::get()`](../src/Api/Sms/Resource1/Inbox/ReportsApi.php#L16) |
| Get outbound SMS message logs | GET | `/sms/1/logs` | [`Sms\Resource1\LogsApi::get()`](../src/Api/Sms/Resource1/LogsApi.php#L17) |
| Preview SMS message | POST | `/sms/1/preview` | [`Sms\Resource1\PreviewApi::post()`](../src/Api/Sms/Resource1/PreviewApi.php#L16) |
| Get outbound SMS message delivery reports | GET | `/sms/1/reports` | [`Sms\Resource1\ReportsApi::get()`](../src/Api/Sms/Resource1/ReportsApi.php#L16) |
| Send SMS message over query parameters | GET | `/sms/1/text/query` | [`Sms\Resource1\Text\QueryApi::get()`](../src/Api/Sms/Resource1/Text/QueryApi.php#L16) |
| Send binary SMS message | POST | `/sms/2/binary/advanced` | [`Sms\Resource2\Binary\AdvancedApi::post()`](../src/Api/Sms/Resource2/Binary/AdvancedApi.php#L16) |
| Send SMS message | POST | `/sms/2/text/advanced` | [`Sms\Resource2\Text\AdvancedApi::post()`](../src/Api/Sms/Resource2/Text/AdvancedApi.php#L16) |
| Get outbound SMS message logs | GET | `/sms/3/logs` | [`Sms\Resource3\LogsApi::get()`](../src/Api/Sms/Resource3/LogsApi.php#L16) |
| Send SMS message | POST | `/sms/3/messages` | [`Sms\Resource3\MessagesApi::post()`](../src/Api/Sms/Resource3/MessagesApi.php#L16) |
| Get outbound SMS message delivery reports | GET | `/sms/3/reports` | [`Sms\Resource3\ReportsApi::get()`](../src/Api/Sms/Resource3/ReportsApi.php#L17) |
| Send SMS message over query parameters | GET | `/sms/3/text/query` | [`Sms\Resource3\Text\QueryApi::get()`](../src/Api/Sms/Resource3/Text/QueryApi.php#L16) |
| Get filtered certificate details page | GET | `/subscriptions/1/certificates` | [`Subscriptions\Resource1\CertificatesApi::get()`](../src/Api/Subscriptions/Resource1/CertificatesApi.php#L22) |
| Upload certificate | POST | `/subscriptions/1/certificates` | [`Subscriptions\Resource1\CertificatesApi::post()`](../src/Api/Subscriptions/Resource1/CertificatesApi.php#L55) |
| Get filtered certificates statuses page | GET | `/subscriptions/1/certificates/status` | [`Subscriptions\Resource1\Certificates\StatusApi::get()`](../src/Api/Subscriptions/Resource1/Certificates/StatusApi.php#L16) |
| Get certificate status by identifier | GET | `/subscriptions/1/certificates/status/{certificateId}` | [`Subscriptions\Resource1\Certificates\StatusApi::getByCertificateId()`](../src/Api/Subscriptions/Resource1/Certificates/StatusApi.php#L45) |
| Test connection to a webhook | POST | `/subscriptions/1/certificates/test/webhook` | [`Subscriptions\Resource1\Certificates\Test\WebhookApi::post()`](../src/Api/Subscriptions/Resource1/Certificates/Test/WebhookApi.php#L14) |
| Delete certificate | DELETE | `/subscriptions/1/certificates/{certificateId}` | [`Subscriptions\Resource1\CertificatesApi::deleteByCertificateId()`](../src/Api/Subscriptions/Resource1/CertificatesApi.php#L87) |
| Get certificate details by identifier | GET | `/subscriptions/1/certificates/{certificateId}` | [`Subscriptions\Resource1\CertificatesApi::getByCertificateId()`](../src/Api/Subscriptions/Resource1/CertificatesApi.php#L116) |
| Get notification profiles | GET | `/subscriptions/1/profiles` | [`Subscriptions\Resource1\ProfilesApi::get()`](../src/Api/Subscriptions/Resource1/ProfilesApi.php#L21) |
| Create notification profile | POST | `/subscriptions/1/profiles` | [`Subscriptions\Resource1\ProfilesApi::post()`](../src/Api/Subscriptions/Resource1/ProfilesApi.php#L54) |
| Delete notification profile | DELETE | `/subscriptions/1/profiles/{profileId}` | [`Subscriptions\Resource1\ProfilesApi::deleteByProfileId()`](../src/Api/Subscriptions/Resource1/ProfilesApi.php#L86) |
| Get single notification profile | GET | `/subscriptions/1/profiles/{profileId}` | [`Subscriptions\Resource1\ProfilesApi::getByProfileId()`](../src/Api/Subscriptions/Resource1/ProfilesApi.php#L115) |
| Update notification profile | PUT | `/subscriptions/1/profiles/{profileId}` | [`Subscriptions\Resource1\ProfilesApi::putByProfileId()`](../src/Api/Subscriptions/Resource1/ProfilesApi.php#L144) |
| Get security settings | GET | `/subscriptions/1/security` | [`Subscriptions\Resource1\SecurityApi::get()`](../src/Api/Subscriptions/Resource1/SecurityApi.php#L21) |
| Create security settings | POST | `/subscriptions/1/security` | [`Subscriptions\Resource1\SecurityApi::post()`](../src/Api/Subscriptions/Resource1/SecurityApi.php#L54) |
| Delete security settings | DELETE | `/subscriptions/1/security/{authId}` | [`Subscriptions\Resource1\SecurityApi::deleteByAuthId()`](../src/Api/Subscriptions/Resource1/SecurityApi.php#L86) |
| Get single security settings | GET | `/subscriptions/1/security/{authId}` | [`Subscriptions\Resource1\SecurityApi::getByAuthId()`](../src/Api/Subscriptions/Resource1/SecurityApi.php#L115) |
| Update security settings | PUT | `/subscriptions/1/security/{authId}` | [`Subscriptions\Resource1\SecurityApi::putByAuthId()`](../src/Api/Subscriptions/Resource1/SecurityApi.php#L144) |
| Get subscriptions | GET | `/subscriptions/1/subscription/{channel}` | [`Subscriptions\Resource1\SubscriptionApi::getByChannel()`](../src/Api/Subscriptions/Resource1/SubscriptionApi.php#L20) |
| Create subscription | POST | `/subscriptions/1/subscription/{channel}` | [`Subscriptions\Resource1\SubscriptionApi::postByChannel()`](../src/Api/Subscriptions/Resource1/SubscriptionApi.php#L55) |
| Delete subscription | DELETE | `/subscriptions/1/subscription/{channel}/{subscriptionId}` | [`Subscriptions\Resource1\Subscription\ByChannelApi::deleteByChannelAndSubscriptionId()`](../src/Api/Subscriptions/Resource1/Subscription/ByChannelApi.php#L16) |
| Get single subscription | GET | `/subscriptions/1/subscription/{channel}/{subscriptionId}` | [`Subscriptions\Resource1\Subscription\ByChannelApi::getByChannelAndSubscriptionId()`](../src/Api/Subscriptions/Resource1/Subscription/ByChannelApi.php#L45) |
| Update subscription | PUT | `/subscriptions/1/subscription/{channel}/{subscriptionId}` | [`Subscriptions\Resource1\Subscription\ByChannelApi::putByChannelAndSubscriptionId()`](../src/Api/Subscriptions/Resource1/Subscription/ByChannelApi.php#L74) |
| Send TikTok events | POST | `/tiktok/1/events` | [`Tiktok\Resource1\EventsApi::post()`](../src/Api/Tiktok/Resource1/EventsApi.php#L15) |
| Get TikTok message logs | GET | `/tiktok/1/logs` | [`Tiktok\Resource1\LogsApi::get()`](../src/Api/Tiktok/Resource1/LogsApi.php#L15) |
| Send TikTok messages | POST | `/tiktok/1/messages` | [`Tiktok\Resource1\MessagesApi::post()`](../src/Api/Tiktok/Resource1/MessagesApi.php#L15) |
| Get TikTok delivery reports | GET | `/tiktok/1/reports` | [`Tiktok\Resource1\ReportsApi::get()`](../src/Api/Tiktok/Resource1/ReportsApi.php#L16) |
| Send advanced voice message | POST | `/tts/3/advanced` | [`Tts\Resource3\AdvancedApi::post()`](../src/Api/Tts/Resource3/AdvancedApi.php#L17) |
| Get sent bulks | GET | `/tts/3/bulks` | [`Tts\Resource3\BulksApi::get()`](../src/Api/Tts/Resource3/BulksApi.php#L18) |
| Reschedule sent bulk | PUT | `/tts/3/bulks` | [`Tts\Resource3\BulksApi::put()`](../src/Api/Tts/Resource3/BulksApi.php#L50) |
| Get sent bulk's status | GET | `/tts/3/bulks/status` | [`Tts\Resource3\Bulks\StatusApi::get()`](../src/Api/Tts/Resource3/Bulks/StatusApi.php#L18) |
| Manage sent bulk's status | PUT | `/tts/3/bulks/status` | [`Tts\Resource3\Bulks\StatusApi::put()`](../src/Api/Tts/Resource3/Bulks/StatusApi.php#L50) |
| Get sent Voice logs | GET | `/tts/3/logs` | [`Tts\Resource3\LogsApi::get()`](../src/Api/Tts/Resource3/LogsApi.php#L17) |
| Send multiple voice messages | POST | `/tts/3/multi` | [`Tts\Resource3\MultiApi::post()`](../src/Api/Tts/Resource3/MultiApi.php#L17) |
| Get Voice Delivery Reports | GET | `/tts/3/reports` | [`Tts\Resource3\ReportsApi::get()`](../src/Api/Tts/Resource3/ReportsApi.php#L16) |
| Send single voice message | POST | `/tts/3/single` | [`Tts\Resource3\SingleApi::post()`](../src/Api/Tts/Resource3/SingleApi.php#L17) |
| Get Voices | GET | `/tts/3/voices/{language}` | [`Tts\Resource3\VoicesApi::getByLanguage()`](../src/Api/Tts/Resource3/VoicesApi.php#L16) |
| Get outbound Viber bot message logs | GET | `/viber-bot/1/logs` | [`ViberBot\Resource1\LogsApi::get()`](../src/Api/ViberBot/Resource1/LogsApi.php#L15) |
| Send a Viber Bot message | POST | `/viber-bot/1/messages` | [`ViberBot\Resource1\MessagesApi::post()`](../src/Api/ViberBot/Resource1/MessagesApi.php#L15) |
| Get Viber Bot delivery reports | GET | `/viber-bot/1/reports` | [`ViberBot\Resource1\ReportsApi::get()`](../src/Api/ViberBot/Resource1/ReportsApi.php#L16) |
| Send Viber file message | POST | `/viber/1/message/file` | [`Viber\Resource1\Message\FileApi::post()`](../src/Api/Viber/Resource1/Message/FileApi.php#L15) |
| Send Viber image message | POST | `/viber/1/message/image` | [`Viber\Resource1\Message\ImageApi::post()`](../src/Api/Viber/Resource1/Message/ImageApi.php#L15) |
| Send Viber text message(s) | POST | `/viber/1/message/text` | [`Viber\Resource1\Message\TextApi::post()`](../src/Api/Viber/Resource1/Message/TextApi.php#L15) |
| Send Viber video message | POST | `/viber/1/message/video` | [`Viber\Resource1\Message\VideoApi::post()`](../src/Api/Viber/Resource1/Message/VideoApi.php#L15) |
| Get Viber templates | GET | `/viber/1/senders/{sender}/templates` | [`Viber\Resource1\Senders\BySender\TemplatesApi::getBySender()`](../src/Api/Viber/Resource1/Senders/BySender/TemplatesApi.php#L18) |
| Create Viber template | POST | `/viber/1/senders/{sender}/templates` | [`Viber\Resource1\Senders\BySender\TemplatesApi::postBySender()`](../src/Api/Viber/Resource1/Senders/BySender/TemplatesApi.php#L49) |
| Delete Viber template | DELETE | `/viber/1/senders/{sender}/templates/{templateId}` | [`Viber\Resource1\Senders\BySender\TemplatesApi::deleteBySenderAndTemplateId()`](../src/Api/Viber/Resource1/Senders/BySender/TemplatesApi.php#L81) |
| Get Viber template | GET | `/viber/1/senders/{sender}/templates/{templateId}` | [`Viber\Resource1\Senders\BySender\TemplatesApi::getBySenderAndTemplateId()`](../src/Api/Viber/Resource1/Senders/BySender/TemplatesApi.php#L108) |
| Update Viber template name | PATCH | `/viber/1/senders/{sender}/templates/{templateId}` | [`Viber\Resource1\Senders\BySender\TemplatesApi::patchBySenderAndTemplateId()`](../src/Api/Viber/Resource1/Senders/BySender/TemplatesApi.php#L137) |
| Get Viber message logs | GET | `/viber/2/logs` | [`Viber\Resource2\LogsApi::get()`](../src/Api/Viber/Resource2/LogsApi.php#L15) |
| Send Viber messages | POST | `/viber/2/messages` | [`Viber\Resource2\MessagesApi::post()`](../src/Api/Viber/Resource2/MessagesApi.php#L15) |
| Get Viber delivery reports | GET | `/viber/2/reports` | [`Viber\Resource2\ReportsApi::get()`](../src/Api/Viber/Resource2/ReportsApi.php#L16) |
| Create campaign | POST | `/vocalize/2/campaigns` | [`Vocalize\Resource2\CampaignsApi::post()`](../src/Api/Vocalize/Resource2/CampaignsApi.php#L16) |
| Get my campaigns | GET | `/vocalize/2/campaigns/me` | [`Vocalize\Resource2\Campaigns\MeApi::get()`](../src/Api/Vocalize/Resource2/Campaigns/MeApi.php#L15) |
| Delete campaign | DELETE | `/vocalize/2/campaigns/{campaignId}` | [`Vocalize\Resource2\CampaignsApi::deleteByCampaignId()`](../src/Api/Vocalize/Resource2/CampaignsApi.php#L37) |
| Get campaign | GET | `/vocalize/2/campaigns/{campaignId}` | [`Vocalize\Resource2\CampaignsApi::getByCampaignId()`](../src/Api/Vocalize/Resource2/CampaignsApi.php#L55) |
| Get campaign leaderboard | GET | `/vocalize/2/campaigns/{campaignId}/leaderboard` | [`Vocalize\Resource2\Campaigns\ByCampaignId\LeaderboardApi::getByCampaignId()`](../src/Api/Vocalize/Resource2/Campaigns/ByCampaignId/LeaderboardApi.php#L16) |
| Delete campaign scores | DELETE | `/vocalize/2/campaigns/{campaignId}/reset` | [`Vocalize\Resource2\Campaigns\ByCampaignId\ResetApi::deleteByCampaignId()`](../src/Api/Vocalize/Resource2/Campaigns/ByCampaignId/ResetApi.php#L14) |
| Update campaign settings | PATCH | `/vocalize/2/campaigns/{campaignId}/settings` | [`Vocalize\Resource2\Campaigns\ByCampaignId\SettingsApi::patchByCampaignId()`](../src/Api/Vocalize/Resource2/Campaigns/ByCampaignId/SettingsApi.php#L16) |
| Get campaign statistics | GET | `/vocalize/2/campaigns/{campaignId}/stats` | [`Vocalize\Resource2\Campaigns\ByCampaignId\StatsApi::getByCampaignId()`](../src/Api/Vocalize/Resource2/Campaigns/ByCampaignId/StatsApi.php#L15) |
| Update score | PUT | `/vocalize/2/scores` | [`Vocalize\Resource2\ScoresApi::put()`](../src/Api/Vocalize/Resource2/ScoresApi.php#L14) |
| Get user score statistics | GET | `/vocalize/2/scores/stats` | [`Vocalize\Resource2\Scores\StatsApi::get()`](../src/Api/Vocalize/Resource2/Scores/StatsApi.php#L15) |
| Get Voice Delivery Reports | GET | `/voice/1/reports` | [`Voice\Resource1\ReportsApi::get()`](../src/Api/Voice/Resource1/ReportsApi.php#L16) |
| Send click-to-call message | POST | `/voice/ctc/1/send` | [`Voice\Ctc\Resource1\SendApi::post()`](../src/Api/Voice/Ctc/Resource1/SendApi.php#L17) |
| Search Voice IVR Recorded Files | GET | `/voice/ivr/1/files` | [`Voice\Ivr\Resource1\FilesApi::get()`](../src/Api/Voice/Ivr/Resource1/FilesApi.php#L17) |
| Download Voice IVR Recorded File. | GET | `/voice/ivr/1/files/{id}` | [`Voice\Ivr\Resource1\FilesApi::getById()`](../src/Api/Voice/Ivr/Resource1/FilesApi.php#L49) |
| Launch IVR Scenario | POST | `/voice/ivr/1/messages` | [`Voice\Ivr\Resource1\MessagesApi::post()`](../src/Api/Voice/Ivr/Resource1/MessagesApi.php#L17) |
| Search Voice IVR Scenarios | GET | `/voice/ivr/1/scenarios` | [`Voice\Ivr\Resource1\ScenariosApi::get()`](../src/Api/Voice/Ivr/Resource1/ScenariosApi.php#L17) |
| Create Voice IVR Scenarios | POST | `/voice/ivr/1/scenarios` | [`Voice\Ivr\Resource1\ScenariosApi::post()`](../src/Api/Voice/Ivr/Resource1/ScenariosApi.php#L46) |
| Delete Voice IVR Scenarios | DELETE | `/voice/ivr/1/scenarios/{id}` | [`Voice\Ivr\Resource1\ScenariosApi::deleteById()`](../src/Api/Voice/Ivr/Resource1/ScenariosApi.php#L76) |
| Get a Voice IVR Scenario | GET | `/voice/ivr/1/scenarios/{id}` | [`Voice\Ivr\Resource1\ScenariosApi::getById()`](../src/Api/Voice/Ivr/Resource1/ScenariosApi.php#L103) |
| Update Voice IVR Scenarios | PUT | `/voice/ivr/1/scenarios/{id}` | [`Voice\Ivr\Resource1\ScenariosApi::putById()`](../src/Api/Voice/Ivr/Resource1/ScenariosApi.php#L132) |
| Get number masking configurations | GET | `/voice/masking/2/config` | [`Voice\Masking\Resource2\ConfigApi::get()`](../src/Api/Voice/Masking/Resource2/ConfigApi.php#L16) |
| Create number masking configuration | POST | `/voice/masking/2/config` | [`Voice\Masking\Resource2\ConfigApi::post()`](../src/Api/Voice/Masking/Resource2/ConfigApi.php#L43) |
| Delete number masking configuration | DELETE | `/voice/masking/2/config/{key}` | [`Voice\Masking\Resource2\ConfigApi::deleteByKey()`](../src/Api/Voice/Masking/Resource2/ConfigApi.php#L73) |
| Get number masking configuration | GET | `/voice/masking/2/config/{key}` | [`Voice\Masking\Resource2\ConfigApi::getByKey()`](../src/Api/Voice/Masking/Resource2/ConfigApi.php#L100) |
| Update number masking configuration | PUT | `/voice/masking/2/config/{key}` | [`Voice\Masking\Resource2\ConfigApi::putByKey()`](../src/Api/Voice/Masking/Resource2/ConfigApi.php#L129) |
| Delete number masking credentials | DELETE | `/voice/masking/2/credentials` | [`Voice\Masking\Resource2\CredentialsApi::delete()`](../src/Api/Voice/Masking/Resource2/CredentialsApi.php#L14) |
| Get number masking credentials | GET | `/voice/masking/2/credentials` | [`Voice\Masking\Resource2\CredentialsApi::get()`](../src/Api/Voice/Masking/Resource2/CredentialsApi.php#L39) |
| Create number masking credentials | POST | `/voice/masking/2/credentials` | [`Voice\Masking\Resource2\CredentialsApi::post()`](../src/Api/Voice/Masking/Resource2/CredentialsApi.php#L66) |
| Update number masking credentials | PUT | `/voice/masking/2/credentials` | [`Voice\Masking\Resource2\CredentialsApi::put()`](../src/Api/Voice/Masking/Resource2/CredentialsApi.php#L96) |
| List uploaded audio files | GET | `/voice/ringless-voicemail/1/audio` | [`Voice\RinglessVoicemail\Resource1\AudioApi::get()`](../src/Api/Voice/RinglessVoicemail/Resource1/AudioApi.php#L17) |
| Upload audio file | POST | `/voice/ringless-voicemail/1/audio` | [`Voice\RinglessVoicemail\Resource1\AudioApi::post()`](../src/Api/Voice/RinglessVoicemail/Resource1/AudioApi.php#L46) |
| Delete audio file | DELETE | `/voice/ringless-voicemail/1/audio/{audioId}` | [`Voice\RinglessVoicemail\Resource1\AudioApi::deleteByAudioId()`](../src/Api/Voice/RinglessVoicemail/Resource1/AudioApi.php#L76) |
| Send ringless voicemail | POST | `/voice/ringless-voicemail/1/messages` | [`Voice\RinglessVoicemail\Resource1\MessagesApi::post()`](../src/Api/Voice/RinglessVoicemail/Resource1/MessagesApi.php#L15) |
| Get ringless voicemail delivery reports | GET | `/voice/ringless-voicemail/1/reports` | [`Voice\RinglessVoicemail\Resource1\ReportsApi::get()`](../src/Api/Voice/RinglessVoicemail/Resource1/ReportsApi.php#L16) |
| Get files | GET | `/webrtc/1/files` | [`Webrtc\Resource1\FilesApi::get()`](../src/Api/Webrtc/Resource1/FilesApi.php#L16) |
| Delete file | DELETE | `/webrtc/1/files/{id}` | [`Webrtc\Resource1\FilesApi::deleteById()`](../src/Api/Webrtc/Resource1/FilesApi.php#L45) |
| Get file | GET | `/webrtc/1/files/{id}` | [`Webrtc\Resource1\FilesApi::getById()`](../src/Api/Webrtc/Resource1/FilesApi.php#L74) |
| Download file | GET | `/webrtc/1/files/{id}/download` | [`Webrtc\Resource1\Files\ById\DownloadApi::getById()`](../src/Api/Webrtc/Resource1/Files/ById/DownloadApi.php#L16) |
| Get WebRTC recordings | GET | `/webrtc/1/recordings` | [`Webrtc\Resource1\RecordingsApi::get()`](../src/Api/Webrtc/Resource1/RecordingsApi.php#L18) |
| Delete WebRTC recording by ID | DELETE | `/webrtc/1/recordings/{id}` | [`Webrtc\Resource1\RecordingsApi::deleteById()`](../src/Api/Webrtc/Resource1/RecordingsApi.php#L47) |
| Download WebRTC recording file | GET | `/webrtc/1/recordings/{id}/download` | [`Webrtc\Resource1\Recordings\ById\DownloadApi::getById()`](../src/Api/Webrtc/Resource1/Recordings/ById/DownloadApi.php#L18) |
| Generate WebRTC Token | POST | `/webrtc/1/token` | [`Webrtc\Resource1\TokenApi::post()`](../src/Api/Webrtc/Resource1/TokenApi.php#L14) |
| Get WebRTC user activity | GET | `/webrtc/1/user-activity` | [`Webrtc\Resource1\UserActivityApi::get()`](../src/Api/Webrtc/Resource1/UserActivityApi.php#L15) |
| Get WebRTC push configurations | GET | `/webrtc/1/webrtc-push-config` | [`Webrtc\Resource1\WebrtcPushConfigApi::get()`](../src/Api/Webrtc/Resource1/WebrtcPushConfigApi.php#L16) |
| Create WebRTC push configuration | POST | `/webrtc/1/webrtc-push-config` | [`Webrtc\Resource1\WebrtcPushConfigApi::post()`](../src/Api/Webrtc/Resource1/WebrtcPushConfigApi.php#L45) |
| Delete WebRTC push configuration | DELETE | `/webrtc/1/webrtc-push-config/{id}` | [`Webrtc\Resource1\WebrtcPushConfigApi::deleteById()`](../src/Api/Webrtc/Resource1/WebrtcPushConfigApi.php#L75) |
| Get WebRTC push configuration | GET | `/webrtc/1/webrtc-push-config/{id}` | [`Webrtc\Resource1\WebrtcPushConfigApi::getById()`](../src/Api/Webrtc/Resource1/WebrtcPushConfigApi.php#L102) |
| Patch WebRTC push configuration | PATCH | `/webrtc/1/webrtc-push-config/{id}` | [`Webrtc\Resource1\WebrtcPushConfigApi::patchById()`](../src/Api/Webrtc/Resource1/WebrtcPushConfigApi.php#L131) |
| Update WebRTC push configuration | PUT | `/webrtc/1/webrtc-push-config/{id}` | [`Webrtc\Resource1\WebrtcPushConfigApi::putById()`](../src/Api/Webrtc/Resource1/WebrtcPushConfigApi.php#L163) |
| Submit conversions | POST | `/whatsapp/1/conversions` | [`Whatsapp\Resource1\ConversionsApi::post()`](../src/Api/Whatsapp/Resource1/ConversionsApi.php#L13) |
| Submit WABA conversions | POST | `/whatsapp/1/conversions/waba` | [`Whatsapp\Resource1\Conversions\WabaApi::post()`](../src/Api/Whatsapp/Resource1/Conversions/WabaApi.php#L13) |
| Add WhatsApp sender | POST | `/whatsapp/1/embedded-signup/registrations/business-account/{businessAccountId}/senders` | [`Whatsapp\Resource1\EmbeddedSignup\Registrations\BusinessAccount\ByBusinessAccountId\SendersApi::postByBusinessAccountId()`](../src/Api/Whatsapp/Resource1/EmbeddedSignup/Registrations/BusinessAccount/ByBusinessAccountId/SendersApi.php#L15) |
| Verify WhatsApp sender | POST | `/whatsapp/1/embedded-signup/registrations/senders/{sender}/verification` | [`Whatsapp\Resource1\EmbeddedSignup\Registrations\Senders\BySender\VerificationApi::postBySender()`](../src/Api/Whatsapp/Resource1/EmbeddedSignup/Registrations/Senders/BySender/VerificationApi.php#L14) |
| Retry WhatsApp sender verification | PUT | `/whatsapp/1/embedded-signup/registrations/senders/{sender}/verification` | [`Whatsapp\Resource1\EmbeddedSignup\Registrations\Senders\BySender\VerificationApi::putBySender()`](../src/Api/Whatsapp/Resource1/EmbeddedSignup/Registrations/Senders/BySender/VerificationApi.php#L44) |
| Send WhatsApp events | POST | `/whatsapp/1/events` | [`Whatsapp\Resource1\EventsApi::post()`](../src/Api/Whatsapp/Resource1/EventsApi.php#L15) |
| Send WhatsApp audio message | POST | `/whatsapp/1/message/audio` | [`Whatsapp\Resource1\Message\AudioApi::post()`](../src/Api/Whatsapp/Resource1/Message/AudioApi.php#L15) |
| Send WhatsApp contact message | POST | `/whatsapp/1/message/contact` | [`Whatsapp\Resource1\Message\ContactApi::post()`](../src/Api/Whatsapp/Resource1/Message/ContactApi.php#L15) |
| Send WhatsApp document message | POST | `/whatsapp/1/message/document` | [`Whatsapp\Resource1\Message\DocumentApi::post()`](../src/Api/Whatsapp/Resource1/Message/DocumentApi.php#L15) |
| Send WhatsApp image message | POST | `/whatsapp/1/message/image` | [`Whatsapp\Resource1\Message\ImageApi::post()`](../src/Api/Whatsapp/Resource1/Message/ImageApi.php#L15) |
| Send WhatsApp interactive buttons message | POST | `/whatsapp/1/message/interactive/buttons` | [`Whatsapp\Resource1\Message\Interactive\ButtonsApi::post()`](../src/Api/Whatsapp/Resource1/Message/Interactive/ButtonsApi.php#L15) |
| Send WhatsApp interactive call permission request message | POST | `/whatsapp/1/message/interactive/call-permission-request` | [`Whatsapp\Resource1\Message\Interactive\CallPermissionRequestApi::post()`](../src/Api/Whatsapp/Resource1/Message/Interactive/CallPermissionRequestApi.php#L15) |
| Send WhatsApp interactive flow message | POST | `/whatsapp/1/message/interactive/flow` | [`Whatsapp\Resource1\Message\Interactive\FlowApi::post()`](../src/Api/Whatsapp/Resource1/Message/Interactive/FlowApi.php#L15) |
| Send WhatsApp interactive in-thread authentication request message | POST | `/whatsapp/1/message/interactive/in-thread-authentication-request` | [`Whatsapp\Resource1\Message\Interactive\InThreadAuthenticationRequestApi::post()`](../src/Api/Whatsapp/Resource1/Message/Interactive/InThreadAuthenticationRequestApi.php#L15) |
| Send WhatsApp interactive list message | POST | `/whatsapp/1/message/interactive/list` | [`Whatsapp\Resource1\Message\Interactive\ListModelApi::post()`](../src/Api/Whatsapp/Resource1/Message/Interactive/ListModelApi.php#L15) |
| Send WhatsApp interactive location request message | POST | `/whatsapp/1/message/interactive/location-request` | [`Whatsapp\Resource1\Message\Interactive\LocationRequestApi::post()`](../src/Api/Whatsapp/Resource1/Message/Interactive/LocationRequestApi.php#L15) |
| Send WhatsApp interactive media carousel message | POST | `/whatsapp/1/message/interactive/media-carousel` | [`Whatsapp\Resource1\Message\Interactive\MediaCarouselApi::post()`](../src/Api/Whatsapp/Resource1/Message/Interactive/MediaCarouselApi.php#L15) |
| Send WhatsApp interactive multi-product message | POST | `/whatsapp/1/message/interactive/multi-product` | [`Whatsapp\Resource1\Message\Interactive\MultiProductApi::post()`](../src/Api/Whatsapp/Resource1/Message/Interactive/MultiProductApi.php#L15) |
| Send WhatsApp interactive order-details message | POST | `/whatsapp/1/message/interactive/order-details` | [`Whatsapp\Resource1\Message\Interactive\OrderDetailsApi::post()`](../src/Api/Whatsapp/Resource1/Message/Interactive/OrderDetailsApi.php#L15) |
| Send WhatsApp interactive order-status message | POST | `/whatsapp/1/message/interactive/order-status` | [`Whatsapp\Resource1\Message\Interactive\OrderStatusApi::post()`](../src/Api/Whatsapp/Resource1/Message/Interactive/OrderStatusApi.php#L15) |
| Send WhatsApp interactive product message | POST | `/whatsapp/1/message/interactive/product` | [`Whatsapp\Resource1\Message\Interactive\ProductApi::post()`](../src/Api/Whatsapp/Resource1/Message/Interactive/ProductApi.php#L15) |
| Send WhatsApp interactive request contact info message | POST | `/whatsapp/1/message/interactive/request-contact-info` | [`Whatsapp\Resource1\Message\Interactive\RequestContactInfoApi::post()`](../src/Api/Whatsapp/Resource1/Message/Interactive/RequestContactInfoApi.php#L15) |
| Send WhatsApp interactive url button message | POST | `/whatsapp/1/message/interactive/url-button` | [`Whatsapp\Resource1\Message\Interactive\UrlButtonApi::post()`](../src/Api/Whatsapp/Resource1/Message/Interactive/UrlButtonApi.php#L15) |
| Send WhatsApp interactive voice button message | POST | `/whatsapp/1/message/interactive/voice-button` | [`Whatsapp\Resource1\Message\Interactive\VoiceButtonApi::post()`](../src/Api/Whatsapp/Resource1/Message/Interactive/VoiceButtonApi.php#L15) |
| Send WhatsApp location message | POST | `/whatsapp/1/message/location` | [`Whatsapp\Resource1\Message\LocationApi::post()`](../src/Api/Whatsapp/Resource1/Message/LocationApi.php#L15) |
| Send WhatsApp sticker message | POST | `/whatsapp/1/message/sticker` | [`Whatsapp\Resource1\Message\StickerApi::post()`](../src/Api/Whatsapp/Resource1/Message/StickerApi.php#L15) |
| Send WhatsApp template message | POST | `/whatsapp/1/message/template` | [`Whatsapp\Resource1\Message\TemplateApi::post()`](../src/Api/Whatsapp/Resource1/Message/TemplateApi.php#L15) |
| Send WhatsApp text message | POST | `/whatsapp/1/message/text` | [`Whatsapp\Resource1\Message\TextApi::post()`](../src/Api/Whatsapp/Resource1/Message/TextApi.php#L15) |
| Send WhatsApp video message | POST | `/whatsapp/1/message/video` | [`Whatsapp\Resource1\Message\VideoApi::post()`](../src/Api/Whatsapp/Resource1/Message/VideoApi.php#L15) |
| Get quality information of WhatsApp senders | GET | `/whatsapp/1/senders/quality` | [`Whatsapp\Resource1\Senders\QualityApi::get()`](../src/Api/Whatsapp/Resource1/Senders/QualityApi.php#L15) |
| Get business info of WhatsApp sender | GET | `/whatsapp/1/senders/{sender}/business-info` | [`Whatsapp\Resource1\Senders\BySender\BusinessInfoApi::getBySender()`](../src/Api/Whatsapp/Resource1/Senders/BySender/BusinessInfoApi.php#L15) |
| Update business info of WhatsApp sender | PATCH | `/whatsapp/1/senders/{sender}/business-info` | [`Whatsapp\Resource1\Senders\BySender\BusinessInfoApi::patchBySender()`](../src/Api/Whatsapp/Resource1/Senders/BySender/BusinessInfoApi.php#L44) |
| Download business logo of WhatsApp sender | GET | `/whatsapp/1/senders/{sender}/business-info/logo` | [`Whatsapp\Resource1\Senders\BySender\BusinessInfo\LogoApi::getBySender()`](../src/Api/Whatsapp/Resource1/Senders/BySender/BusinessInfo/LogoApi.php#L16) |
| Get calling status | GET | `/whatsapp/1/senders/{sender}/calls` | [`Whatsapp\Resource1\Senders\BySender\CallsApi::getBySender()`](../src/Api/Whatsapp/Resource1/Senders/BySender/CallsApi.php#L15) |
| Disable WhatsApp Voice | POST | `/whatsapp/1/senders/{sender}/calls/disable` | [`Whatsapp\Resource1\Senders\BySender\Calls\DisableApi::postBySender()`](../src/Api/Whatsapp/Resource1/Senders/BySender/Calls/DisableApi.php#L14) |
| Enable WhatsApp Voice | POST | `/whatsapp/1/senders/{sender}/calls/enable` | [`Whatsapp\Resource1\Senders\BySender\Calls\EnableApi::postBySender()`](../src/Api/Whatsapp/Resource1/Senders/BySender/Calls/EnableApi.php#L14) |
| Get calling permission | GET | `/whatsapp/1/senders/{sender}/calls/{identifier}/permissions` | [`Whatsapp\Resource1\Senders\BySender\Calls\ByIdentifier\PermissionsApi::getBySenderAndIdentifier()`](../src/Api/Whatsapp/Resource1/Senders/BySender/Calls/ByIdentifier/PermissionsApi.php#L15) |
| Get WhatsApp Flows | GET | `/whatsapp/1/senders/{sender}/flows` | [`Whatsapp\Resource1\Senders\BySender\FlowsApi::getBySender()`](../src/Api/Whatsapp/Resource1/Senders/BySender/FlowsApi.php#L16) |
| Create WhatsApp Flow | POST | `/whatsapp/1/senders/{sender}/flows` | [`Whatsapp\Resource1\Senders\BySender\FlowsApi::postBySender()`](../src/Api/Whatsapp/Resource1/Senders/BySender/FlowsApi.php#L45) |
| Generate WhatsApp Flow | POST | `/whatsapp/1/senders/{sender}/flows/generate` | [`Whatsapp\Resource1\Senders\BySender\Flows\GenerateApi::postBySender()`](../src/Api/Whatsapp/Resource1/Senders/BySender/Flows/GenerateApi.php#L15) |
| Delete WhatsApp Flow | DELETE | `/whatsapp/1/senders/{sender}/flows/{flowId}` | [`Whatsapp\Resource1\Senders\BySender\FlowsApi::deleteBySenderAndFlowId()`](../src/Api/Whatsapp/Resource1/Senders/BySender/FlowsApi.php#L77) |
| Update WhatsApp Flow | PATCH | `/whatsapp/1/senders/{sender}/flows/{flowId}` | [`Whatsapp\Resource1\Senders\BySender\FlowsApi::patchBySenderAndFlowId()`](../src/Api/Whatsapp/Resource1/Senders/BySender/FlowsApi.php#L104) |
| Deprecate WhatsApp Flow | POST | `/whatsapp/1/senders/{sender}/flows/{flowId}/deprecate` | [`Whatsapp\Resource1\Senders\BySender\Flows\ByFlowId\DeprecateApi::postBySenderAndFlowId()`](../src/Api/Whatsapp/Resource1/Senders/BySender/Flows/ByFlowId/DeprecateApi.php#L14) |
| Get WhatsApp Flow JSON | GET | `/whatsapp/1/senders/{sender}/flows/{flowId}/json` | [`Whatsapp\Resource1\Senders\BySender\Flows\ByFlowId\JsonApi::getBySenderAndFlowId()`](../src/Api/Whatsapp/Resource1/Senders/BySender/Flows/ByFlowId/JsonApi.php#L16) |
| Add WhatsApp Flow JSON | PUT | `/whatsapp/1/senders/{sender}/flows/{flowId}/json` | [`Whatsapp\Resource1\Senders\BySender\Flows\ByFlowId\JsonApi::putBySenderAndFlowId()`](../src/Api/Whatsapp/Resource1/Senders/BySender/Flows/ByFlowId/JsonApi.php#L45) |
| Get WhatsApp Flow's preview | GET | `/whatsapp/1/senders/{sender}/flows/{flowId}/preview` | [`Whatsapp\Resource1\Senders\BySender\Flows\ByFlowId\PreviewApi::getBySenderAndFlowId()`](../src/Api/Whatsapp/Resource1/Senders/BySender/Flows/ByFlowId/PreviewApi.php#L15) |
| Publish WhatsApp Flow | POST | `/whatsapp/1/senders/{sender}/flows/{flowId}/publish` | [`Whatsapp\Resource1\Senders\BySender\Flows\ByFlowId\PublishApi::postBySenderAndFlowId()`](../src/Api/Whatsapp/Resource1/Senders/BySender/Flows/ByFlowId/PublishApi.php#L14) |
| Delete media | DELETE | `/whatsapp/1/senders/{sender}/media` | [`Whatsapp\Resource1\Senders\BySender\MediaApi::deleteBySender()`](../src/Api/Whatsapp/Resource1/Senders/BySender/MediaApi.php#L18) |
| Download inbound media | GET | `/whatsapp/1/senders/{sender}/media/{mediaId}` | [`Whatsapp\Resource1\Senders\BySender\MediaApi::getBySenderAndMediaId()`](../src/Api/Whatsapp/Resource1/Senders/BySender/MediaApi.php#L48) |
| Get media metadata | HEAD | `/whatsapp/1/senders/{sender}/media/{mediaId}` | [`Whatsapp\Resource1\Senders\BySender\MediaApi::headBySenderAndMediaId()`](../src/Api/Whatsapp/Resource1/Senders/BySender/MediaApi.php#L82) |
| Mark as read | POST | `/whatsapp/1/senders/{sender}/message/{messageId}/read` | [`Whatsapp\Resource1\Senders\BySender\Message\ByMessageId\ReadApi::postBySenderAndMessageId()`](../src/Api/Whatsapp/Resource1/Senders/BySender/Message/ByMessageId/ReadApi.php#L14) |
| Get Brazil payment status | GET | `/whatsapp/1/senders/{sender}/payments/br/{paymentId}` | [`Whatsapp\Resource1\Senders\BySender\Payments\BrApi::getBySenderAndPaymentId()`](../src/Api/Whatsapp/Resource1/Senders/BySender/Payments/BrApi.php#L15) |
| Get India UPI PayU payment status | GET | `/whatsapp/1/senders/{sender}/payments/upi/payu/{paymentId}` | [`Whatsapp\Resource1\Senders\BySender\Payments\Upi\PayuApi::getBySenderAndPaymentId()`](../src/Api/Whatsapp/Resource1/Senders/BySender/Payments/Upi/PayuApi.php#L15) |
| Get India UPI PayU/Razorpay payment status | GET | `/whatsapp/1/senders/{sender}/payments/upi/{paymentId}` | [`Whatsapp\Resource1\Senders\BySender\Payments\UpiApi::getBySenderAndPaymentId()`](../src/Api/Whatsapp/Resource1/Senders/BySender/Payments/UpiApi.php#L15) |
| Get WhatsApp sender public key | GET | `/whatsapp/1/senders/{sender}/public-key` | [`Whatsapp\Resource1\Senders\BySender\PublicKeyApi::getBySender()`](../src/Api/Whatsapp/Resource1/Senders/BySender/PublicKeyApi.php#L15) |
| Upload WhatsApp sender public key | POST | `/whatsapp/1/senders/{sender}/public-key` | [`Whatsapp\Resource1\Senders\BySender\PublicKeyApi::postBySender()`](../src/Api/Whatsapp/Resource1/Senders/BySender/PublicKeyApi.php#L44) |
| Get WhatsApp Templates | GET | `/whatsapp/1/senders/{sender}/templates` | [`Whatsapp\Resource1\Senders\BySender\TemplatesApi::getBySender()`](../src/Api/Whatsapp/Resource1/Senders/BySender/TemplatesApi.php#L15) |
| Create WhatsApp Template | POST | `/whatsapp/1/senders/{sender}/templates` | [`Whatsapp\Resource1\Senders\BySender\TemplatesApi::postBySender()`](../src/Api/Whatsapp/Resource1/Senders/BySender/TemplatesApi.php#L44) |
| Get account WhatsApp templates | GET | `/whatsapp/1/templates` | [`Whatsapp\Resource1\TemplatesApi::get()`](../src/Api/Whatsapp/Resource1/TemplatesApi.php#L15) |
| Delete identity | DELETE | `/whatsapp/1/{sender}/contacts/{userIdentifier}/identity` | [`Whatsapp\Resource1\BySender\Contacts\ByUserIdentifier\IdentityApi::deleteBySenderAndUserIdentifier()`](../src/Api/Whatsapp/Resource1/BySender/Contacts/ByUserIdentifier/IdentityApi.php#L15) |
| Get identity | GET | `/whatsapp/1/{sender}/contacts/{userIdentifier}/identity` | [`Whatsapp\Resource1\BySender\Contacts\ByUserIdentifier\IdentityApi::getBySenderAndUserIdentifier()`](../src/Api/Whatsapp/Resource1/BySender/Contacts/ByUserIdentifier/IdentityApi.php#L42) |
| Confirm identity | PUT | `/whatsapp/1/{sender}/contacts/{userIdentifier}/identity` | [`Whatsapp\Resource1\BySender\Contacts\ByUserIdentifier\IdentityApi::putBySenderAndUserIdentifier()`](../src/Api/Whatsapp/Resource1/BySender/Contacts/ByUserIdentifier/IdentityApi.php#L71) |
| Get WhatsApp Templates | GET | `/whatsapp/2/senders/{sender}/templates` | [`Whatsapp\Resource2\Senders\BySender\TemplatesApi::getBySender()`](../src/Api/Whatsapp/Resource2/Senders/BySender/TemplatesApi.php#L21) |
| Create WhatsApp Template | POST | `/whatsapp/2/senders/{sender}/templates` | [`Whatsapp\Resource2\Senders\BySender\TemplatesApi::postBySender()`](../src/Api/Whatsapp/Resource2/Senders/BySender/TemplatesApi.php#L50) |
| Delete WhatsApp Template | DELETE | `/whatsapp/2/senders/{sender}/templates/{id}` | [`Whatsapp\Resource2\Senders\BySender\TemplatesApi::deleteBySenderAndId()`](../src/Api/Whatsapp/Resource2/Senders/BySender/TemplatesApi.php#L82) |
| Get WhatsApp Template | GET | `/whatsapp/2/senders/{sender}/templates/{id}` | [`Whatsapp\Resource2\Senders\BySender\TemplatesApi::getBySenderAndId()`](../src/Api/Whatsapp/Resource2/Senders/BySender/TemplatesApi.php#L109) |
| Edit WhatsApp Template | PATCH | `/whatsapp/2/senders/{sender}/templates/{id}` | [`Whatsapp\Resource2\Senders\BySender\TemplatesApi::patchBySenderAndId()`](../src/Api/Whatsapp/Resource2/Senders/BySender/TemplatesApi.php#L138) |
| Get Zalo logs | GET | `/zalo/1/logs` | [`Zalo\Resource1\LogsApi::get()`](../src/Api/Zalo/Resource1/LogsApi.php#L16) |
| Upload Zalo media | POST | `/zalo/1/sender/{sender}/media` | [`Zalo\Resource1\Sender\BySender\MediaApi::postBySender()`](../src/Api/Zalo/Resource1/Sender/BySender/MediaApi.php#L20) |
| Get Zalo media | GET | `/zalo/1/sender/{sender}/media/{mediaId}` | [`Zalo\Resource1\Sender\BySender\MediaApi::getBySenderAndMediaId()`](../src/Api/Zalo/Resource1/Sender/BySender/MediaApi.php#L56) |
| Get Zalo sender public key | GET | `/zalo/1/sender/{sender}/public-key` | [`Zalo\Resource1\Sender\BySender\PublicKeyApi::getBySender()`](../src/Api/Zalo/Resource1/Sender/BySender/PublicKeyApi.php#L15) |
| Create Zalo sender public key | POST | `/zalo/1/sender/{sender}/public-key` | [`Zalo\Resource1\Sender\BySender\PublicKeyApi::postBySender()`](../src/Api/Zalo/Resource1/Sender/BySender/PublicKeyApi.php#L44) |
| Get Zalo quota | GET | `/zalo/1/sender/{sender}/quota` | [`Zalo\Resource1\Sender\BySender\QuotaApi::getBySender()`](../src/Api/Zalo/Resource1/Sender/BySender/QuotaApi.php#L15) |
| Get Zalo templates | GET | `/zalo/1/sender/{sender}/templates` | [`Zalo\Resource1\Sender\BySender\TemplatesApi::getBySender()`](../src/Api/Zalo/Resource1/Sender/BySender/TemplatesApi.php#L17) |
| Get Zalo template | GET | `/zalo/1/sender/{sender}/templates/{templateName}` | [`Zalo\Resource1\Sender\BySender\TemplatesApi::getBySenderAndTemplateName()`](../src/Api/Zalo/Resource1/Sender/BySender/TemplatesApi.php#L48) |
| Send Zalo messages | POST | `/zalo/2/messages` | [`Zalo\Resource2\MessagesApi::post()`](../src/Api/Zalo/Resource2/MessagesApi.php#L15) |
| Create Zalo template | POST | `/zalo/2/sender/{sender}/templates` | [`Zalo\Resource2\Sender\BySender\TemplatesApi::postBySender()`](../src/Api/Zalo/Resource2/Sender/BySender/TemplatesApi.php#L17) |
| Edit Zalo template | PUT | `/zalo/2/sender/{sender}/templates/{templateName}` | [`Zalo\Resource2\Sender\BySender\TemplatesApi::putBySenderAndTemplateName()`](../src/Api/Zalo/Resource2/Sender/BySender/TemplatesApi.php#L49) |
