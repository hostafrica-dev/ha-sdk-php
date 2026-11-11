# # UpdateDomainLockStatusRequestContent

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**domain_id** | **string** | Domain service id - must be sent as a string |
**lock_status** | **bool** | True to lock (prevent transfer), false to unlock |
**two_fa_code** | **string** | OTP from email/TOTP when upstream returns 403 two-factor required; forwarded as 2fa_code | [optional]
**two_fa_backup** | **string** | Backup 2FA code when OTP is unavailable; forwarded as 2fa_backup | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
