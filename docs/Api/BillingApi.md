# HostAfrica\SDK\BillingApi



All URIs are relative to https://api.hostafrica.com, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getInvoiceDetails()**](BillingApi.md#getInvoiceDetails) | **POST** /billing/get-invoice-details |  |
| [**listInvoices()**](BillingApi.md#listInvoices) | **POST** /billing/list-invoices |  |


## `getInvoiceDetails()`

```php
getInvoiceDetails($get_invoice_details_request_content): \HostAfrica\SDK\Model\GetInvoiceDetailsResponseContent
```



Gets details for a single invoice, including line items, payee information, and transactions

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\BillingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$get_invoice_details_request_content = new \HostAfrica\SDK\Model\GetInvoiceDetailsRequestContent(); // \HostAfrica\SDK\Model\GetInvoiceDetailsRequestContent

try {
    $result = $apiInstance->getInvoiceDetails($get_invoice_details_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling BillingApi->getInvoiceDetails: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **get_invoice_details_request_content** | [**\HostAfrica\SDK\Model\GetInvoiceDetailsRequestContent**](../Model/GetInvoiceDetailsRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\GetInvoiceDetailsResponseContent**](../Model/GetInvoiceDetailsResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listInvoices()`

```php
listInvoices(): \HostAfrica\SDK\Model\ListInvoicesResponseContent
```



Lists invoices for the authenticated user

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\BillingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listInvoices();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling BillingApi->listInvoices: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\HostAfrica\SDK\Model\ListInvoicesResponseContent**](../Model/ListInvoicesResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
