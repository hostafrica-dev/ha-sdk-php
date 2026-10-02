# # InvoiceDetails

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**invoice_id** | **string** | Unique invoice identifier - must be sent as a string |
**invoice_number** | **string** | Human-readable invoice number when assigned |
**issued_to** | [**\HostAfrica\SDK\Model\InvoiceIssuedTo**](InvoiceIssuedTo.md) |  |
**date** | **string** | Invoice issue date (ISO 8601) |
**due_date** | **string** | Invoice due date (ISO 8601) |
**date_paid** | **string** | Date the invoice was paid (ISO 8601), if paid | [optional]
**subtotal** | **string** | Invoice subtotal excluding tax as a decimal string |
**credit** | **string** | Credit applied as a decimal string |
**tax** | **string** | Primary tax amount as a decimal string |
**tax2** | **string** | Secondary tax amount as a decimal string. Omitted when a second tax is not configured. | [optional]
**total** | **string** | Invoice total including tax as a decimal string |
**tax_rate** | **string** | Primary tax rate as a decimal string |
**tax_rate2** | **string** | Secondary tax rate as a decimal string. Omitted when a second tax is not configured. | [optional]
**status** | **string** | Invoice status (e.g. Paid, Unpaid, Cancelled, Refunded) |
**payment_method** | **string** | Payment method identifier |
**total_due** | **string** | Amount still due as a decimal string |
**notes** | **string** | Invoice notes |
**items** | [**\HostAfrica\SDK\Model\InvoiceItem[]**](InvoiceItem.md) | Invoice line items |
**transactions** | [**\HostAfrica\SDK\Model\InvoiceTransaction[]**](InvoiceTransaction.md) | Payment and refund transactions on the invoice |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
