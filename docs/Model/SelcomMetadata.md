# # SelcomMetadata

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**amount** | **string** | Due amount formatted for display (e.g. \&quot;TZS 29,000.00\&quot;). Non-TZS amounts are converted using the WHMCS currency rate. |
**pesa_account** | **string** | Selcom Pesa account: 5-digit padded client id plus 6-digit padded invoice id |
**mobile_reference** | **string** | Mobile payment reference: 61107370 plus the same padded client and invoice ids |
**ussd_code** | **string** | USSD shortcode for Selcom (always *150*50*1#) |
**instructions** | **string** | WHMCS Selcom alt-gateway instructions HTML with placeholders filled |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
