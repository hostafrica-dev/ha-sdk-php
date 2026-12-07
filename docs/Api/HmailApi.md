# HostAfrica\SDK\HmailApi



All URIs are relative to https://api.hostafrica.com, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**createHmailAccount()**](HmailApi.md#createHmailAccount) | **POST** /hmail/create-hmail-account |  |
| [**createHmailAlias()**](HmailApi.md#createHmailAlias) | **POST** /hmail/create-hmail-alias |  |
| [**createHmailForwarder()**](HmailApi.md#createHmailForwarder) | **POST** /hmail/create-hmail-forwarder |  |
| [**deleteHmailAlias()**](HmailApi.md#deleteHmailAlias) | **POST** /hmail/delete-hmail-alias |  |
| [**deleteHmailForwarder()**](HmailApi.md#deleteHmailForwarder) | **POST** /hmail/delete-hmail-forwarder |  |
| [**getHmailConnectionInfo()**](HmailApi.md#getHmailConnectionInfo) | **POST** /hmail/get-hmail-connection-info |  |
| [**getHmailQuota()**](HmailApi.md#getHmailQuota) | **POST** /hmail/get-hmail-quota |  |
| [**getHmailServiceInfo()**](HmailApi.md#getHmailServiceInfo) | **POST** /hmail/get-hmail-service-info |  |
| [**listHmailAccounts()**](HmailApi.md#listHmailAccounts) | **POST** /hmail/list-hmail-accounts |  |
| [**listHmailAliases()**](HmailApi.md#listHmailAliases) | **POST** /hmail/list-hmail-aliases |  |
| [**listHmailForwarders()**](HmailApi.md#listHmailForwarders) | **POST** /hmail/list-hmail-forwarders |  |
| [**listHmailServices()**](HmailApi.md#listHmailServices) | **POST** /hmail/list-hmail-services |  |
| [**updateHmailAccount()**](HmailApi.md#updateHmailAccount) | **POST** /hmail/update-hmail-account |  |


## `createHmailAccount()`

```php
createHmailAccount($create_hmail_account_request_content): \HostAfrica\SDK\Model\CreateHmailAccountResponseContent
```



Creates a mailbox on an HMailPlus service. Upstream manage action: create_email_account. Pass local part or full address in mail; password is never logged. first_name and last_name are required: the mailbox provider rejects creation when either is missing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HmailApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_hmail_account_request_content = new \HostAfrica\SDK\Model\CreateHmailAccountRequestContent(); // \HostAfrica\SDK\Model\CreateHmailAccountRequestContent

try {
    $result = $apiInstance->createHmailAccount($create_hmail_account_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HmailApi->createHmailAccount: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_hmail_account_request_content** | [**\HostAfrica\SDK\Model\CreateHmailAccountRequestContent**](../Model/CreateHmailAccountRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\CreateHmailAccountResponseContent**](../Model/CreateHmailAccountResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createHmailAlias()`

```php
createHmailAlias($create_hmail_alias_request_content): \HostAfrica\SDK\Model\CreateHmailAliasResponseContent
```



Creates an alias for a mailbox. Upstream manage action: create_email_alias.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HmailApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_hmail_alias_request_content = new \HostAfrica\SDK\Model\CreateHmailAliasRequestContent(); // \HostAfrica\SDK\Model\CreateHmailAliasRequestContent

try {
    $result = $apiInstance->createHmailAlias($create_hmail_alias_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HmailApi->createHmailAlias: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_hmail_alias_request_content** | [**\HostAfrica\SDK\Model\CreateHmailAliasRequestContent**](../Model/CreateHmailAliasRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\CreateHmailAliasResponseContent**](../Model/CreateHmailAliasResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createHmailForwarder()`

```php
createHmailForwarder($create_hmail_forwarder_request_content): \HostAfrica\SDK\Model\CreateHmailForwarderResponseContent
```



Creates an email forwarder. Upstream manage action: create_email_forwarder.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HmailApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_hmail_forwarder_request_content = new \HostAfrica\SDK\Model\CreateHmailForwarderRequestContent(); // \HostAfrica\SDK\Model\CreateHmailForwarderRequestContent

try {
    $result = $apiInstance->createHmailForwarder($create_hmail_forwarder_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HmailApi->createHmailForwarder: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_hmail_forwarder_request_content** | [**\HostAfrica\SDK\Model\CreateHmailForwarderRequestContent**](../Model/CreateHmailForwarderRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\CreateHmailForwarderResponseContent**](../Model/CreateHmailForwarderResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteHmailAlias()`

```php
deleteHmailAlias($delete_hmail_alias_request_content): \HostAfrica\SDK\Model\DeleteHmailAliasResponseContent
```



Deletes an alias from a mailbox. Upstream manage action: delete_email_alias.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HmailApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$delete_hmail_alias_request_content = new \HostAfrica\SDK\Model\DeleteHmailAliasRequestContent(); // \HostAfrica\SDK\Model\DeleteHmailAliasRequestContent

try {
    $result = $apiInstance->deleteHmailAlias($delete_hmail_alias_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HmailApi->deleteHmailAlias: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **delete_hmail_alias_request_content** | [**\HostAfrica\SDK\Model\DeleteHmailAliasRequestContent**](../Model/DeleteHmailAliasRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\DeleteHmailAliasResponseContent**](../Model/DeleteHmailAliasResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteHmailForwarder()`

```php
deleteHmailForwarder($delete_hmail_forwarder_request_content): \HostAfrica\SDK\Model\DeleteHmailForwarderResponseContent
```



Deletes an email forwarder by source address. Upstream manage action: delete_email_forwarder.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HmailApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$delete_hmail_forwarder_request_content = new \HostAfrica\SDK\Model\DeleteHmailForwarderRequestContent(); // \HostAfrica\SDK\Model\DeleteHmailForwarderRequestContent

try {
    $result = $apiInstance->deleteHmailForwarder($delete_hmail_forwarder_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HmailApi->deleteHmailForwarder: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **delete_hmail_forwarder_request_content** | [**\HostAfrica\SDK\Model\DeleteHmailForwarderRequestContent**](../Model/DeleteHmailForwarderRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\DeleteHmailForwarderResponseContent**](../Model/DeleteHmailForwarderResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getHmailConnectionInfo()`

```php
getHmailConnectionInfo($get_hmail_connection_info_request_content): \HostAfrica\SDK\Model\GetHmailConnectionInfoResponseContent
```



Returns HMailPlus IMAP/POP3/SMTP and webmail connection settings (static HostAfrica HMailPlus hosts). Optionally scopes to a service_id for agents that already resolved the service.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HmailApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$get_hmail_connection_info_request_content = new \HostAfrica\SDK\Model\GetHmailConnectionInfoRequestContent(); // \HostAfrica\SDK\Model\GetHmailConnectionInfoRequestContent

try {
    $result = $apiInstance->getHmailConnectionInfo($get_hmail_connection_info_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HmailApi->getHmailConnectionInfo: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **get_hmail_connection_info_request_content** | [**\HostAfrica\SDK\Model\GetHmailConnectionInfoRequestContent**](../Model/GetHmailConnectionInfoRequestContent.md)|  | [optional] |

### Return type

[**\HostAfrica\SDK\Model\GetHmailConnectionInfoResponseContent**](../Model/GetHmailConnectionInfoResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getHmailQuota()`

```php
getHmailQuota($get_hmail_quota_request_content): \HostAfrica\SDK\Model\GetHmailQuotaResponseContent
```



Returns mailbox, alias, and forwarder quota usage for an HMailPlus service. Upstream manage action: get_quota_info.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HmailApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$get_hmail_quota_request_content = new \HostAfrica\SDK\Model\GetHmailQuotaRequestContent(); // \HostAfrica\SDK\Model\GetHmailQuotaRequestContent

try {
    $result = $apiInstance->getHmailQuota($get_hmail_quota_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HmailApi->getHmailQuota: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **get_hmail_quota_request_content** | [**\HostAfrica\SDK\Model\GetHmailQuotaRequestContent**](../Model/GetHmailQuotaRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\GetHmailQuotaResponseContent**](../Model/GetHmailQuotaResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getHmailServiceInfo()`

```php
getHmailServiceInfo($get_hmail_service_info_request_content): \HostAfrica\SDK\Model\GetHmailServiceInfoResponseContent
```



Returns basic HMailPlus service info (domain, context, hostname). Upstream manage action: get_service_info.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HmailApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$get_hmail_service_info_request_content = new \HostAfrica\SDK\Model\GetHmailServiceInfoRequestContent(); // \HostAfrica\SDK\Model\GetHmailServiceInfoRequestContent

try {
    $result = $apiInstance->getHmailServiceInfo($get_hmail_service_info_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HmailApi->getHmailServiceInfo: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **get_hmail_service_info_request_content** | [**\HostAfrica\SDK\Model\GetHmailServiceInfoRequestContent**](../Model/GetHmailServiceInfoRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\GetHmailServiceInfoResponseContent**](../Model/GetHmailServiceInfoResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listHmailAccounts()`

```php
listHmailAccounts($list_hmail_accounts_request_content): \HostAfrica\SDK\Model\ListHmailAccountsResponseContent
```



Lists mailboxes on an HMailPlus service. Upstream manage action: get_email_accounts.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HmailApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_hmail_accounts_request_content = new \HostAfrica\SDK\Model\ListHmailAccountsRequestContent(); // \HostAfrica\SDK\Model\ListHmailAccountsRequestContent

try {
    $result = $apiInstance->listHmailAccounts($list_hmail_accounts_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HmailApi->listHmailAccounts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_hmail_accounts_request_content** | [**\HostAfrica\SDK\Model\ListHmailAccountsRequestContent**](../Model/ListHmailAccountsRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\ListHmailAccountsResponseContent**](../Model/ListHmailAccountsResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listHmailAliases()`

```php
listHmailAliases($list_hmail_aliases_request_content): \HostAfrica\SDK\Model\ListHmailAliasesResponseContent
```



Lists email aliases on an HMailPlus service. Upstream manage action: get_email_aliases.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HmailApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_hmail_aliases_request_content = new \HostAfrica\SDK\Model\ListHmailAliasesRequestContent(); // \HostAfrica\SDK\Model\ListHmailAliasesRequestContent

try {
    $result = $apiInstance->listHmailAliases($list_hmail_aliases_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HmailApi->listHmailAliases: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_hmail_aliases_request_content** | [**\HostAfrica\SDK\Model\ListHmailAliasesRequestContent**](../Model/ListHmailAliasesRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\ListHmailAliasesResponseContent**](../Model/ListHmailAliasesResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listHmailForwarders()`

```php
listHmailForwarders($list_hmail_forwarders_request_content): \HostAfrica\SDK\Model\ListHmailForwardersResponseContent
```



Lists email forwarders on an HMailPlus service. Upstream manage action: get_email_forwarders.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HmailApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_hmail_forwarders_request_content = new \HostAfrica\SDK\Model\ListHmailForwardersRequestContent(); // \HostAfrica\SDK\Model\ListHmailForwardersRequestContent

try {
    $result = $apiInstance->listHmailForwarders($list_hmail_forwarders_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HmailApi->listHmailForwarders: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_hmail_forwarders_request_content** | [**\HostAfrica\SDK\Model\ListHmailForwardersRequestContent**](../Model/ListHmailForwardersRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\ListHmailForwardersResponseContent**](../Model/ListHmailForwardersResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listHmailServices()`

```php
listHmailServices(): \HostAfrica\SDK\Model\ListHmailServicesResponseContent
```



Lists HMailPlus (Open-Xchange) email services for the authenticated client. Filters upstream GET /api/v1/services to product_module=openxchange.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HmailApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listHmailServices();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HmailApi->listHmailServices: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\HostAfrica\SDK\Model\ListHmailServicesResponseContent**](../Model/ListHmailServicesResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateHmailAccount()`

```php
updateHmailAccount($update_hmail_account_request_content): \HostAfrica\SDK\Model\UpdateHmailAccountResponseContent
```



Updates a mailbox on an HMailPlus service (name fields, display name, optional password). Upstream manage action: update_email_account.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HmailApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_hmail_account_request_content = new \HostAfrica\SDK\Model\UpdateHmailAccountRequestContent(); // \HostAfrica\SDK\Model\UpdateHmailAccountRequestContent

try {
    $result = $apiInstance->updateHmailAccount($update_hmail_account_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HmailApi->updateHmailAccount: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_hmail_account_request_content** | [**\HostAfrica\SDK\Model\UpdateHmailAccountRequestContent**](../Model/UpdateHmailAccountRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\UpdateHmailAccountResponseContent**](../Model/UpdateHmailAccountResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
