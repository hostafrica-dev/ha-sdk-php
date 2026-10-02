# # InvoiceTransaction

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | Transaction identifier |
**gateway** | **string** | Payment gateway identifier | [optional]
**date** | **string** | Transaction date (ISO 8601 or upstream date string) | [optional]
**description** | **string** | Transaction description | [optional]
**amount_in** | **string** | Amount received as a decimal string | [optional]
**fees** | **string** | Gateway fees as a decimal string | [optional]
**amount_out** | **string** | Amount paid out (e.g. refund) as a decimal string | [optional]
**trans_id** | **string** | Gateway transaction reference | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
