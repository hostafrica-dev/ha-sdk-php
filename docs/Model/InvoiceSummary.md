# # InvoiceSummary

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**invoice_id** | **string** | Unique invoice identifier - must be sent as a string |
**invoice_number** | **string** | Human-readable invoice number when assigned |
**date** | **string** | Invoice issue date (ISO 8601) |
**due_date** | **string** | Invoice due date (ISO 8601) |
**status** | **string** | Invoice status (e.g. Paid, Unpaid, Cancelled, Refunded) |
**tax** | **string** | Primary tax amount as a decimal string |
**tax2** | **string** | Secondary tax amount as a decimal string. Omitted when a second tax is not configured. | [optional]
**tax_rate** | **string** | Primary tax rate as a decimal string |
**tax_rate2** | **string** | Secondary tax rate as a decimal string. Omitted when a second tax is not configured. | [optional]
**total** | **string** | Invoice total including tax as a decimal string |
**subtotal** | **string** | Invoice subtotal excluding tax as a decimal string |
**grand_total** | **string** | Grand total as a decimal string |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
