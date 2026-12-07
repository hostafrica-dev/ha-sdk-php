# # CreateHmailAccountRequestContent

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**service_id** | **string** | Service ID - must be sent as a string |
**mail** | **string** | Mailbox address (full email preferred; local part is expanded using the service domain) |
**password** | **string** | Mailbox password |
**name** | **string** | Login name; defaults to mail when omitted. Must be the full email when set. | [optional]
**first_name** | **string** | Given / first name. Required by the mailbox provider. |
**last_name** | **string** | Surname / last name. Required by the mailbox provider. |
**display_name** | **string** | Display name; derived from first/last when omitted | [optional]
**language** | **string** | Mailbox language (e.g. en_US) | [optional]
**timezone** | **string** | Mailbox timezone (e.g. UTC or Africa/Johannesburg) | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
