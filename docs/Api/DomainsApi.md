# HostAfrica\SDK\DomainsApi

Check domain availability and generate AI-powered domain name suggestions. Public MCP tools — no account required.

All URIs are relative to https://api.hostafrica.com, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**addDnssecRecord()**](DomainsApi.md#addDnssecRecord) | **POST** /domain/add-dnssec-record |  |
| [**addDomainRedirect()**](DomainsApi.md#addDomainRedirect) | **POST** /domain/add-redirect |  |
| [**checkDomainAvailability()**](DomainsApi.md#checkDomainAvailability) | **POST** /domain/check-availability |  |
| [**deleteDnssecRecord()**](DomainsApi.md#deleteDnssecRecord) | **POST** /domain/delete-dnssec-record |  |
| [**deleteDomainRedirect()**](DomainsApi.md#deleteDomainRedirect) | **POST** /domain/delete-redirect |  |
| [**deletePrivateNameserver()**](DomainsApi.md#deletePrivateNameserver) | **POST** /domain/delete-private-nameserver |  |
| [**getDomain()**](DomainsApi.md#getDomain) | **POST** /domain/get-domain |  |
| [**getDomainContacts()**](DomainsApi.md#getDomainContacts) | **POST** /domain/get-domain-contacts |  |
| [**getDomainRedirectDetails()**](DomainsApi.md#getDomainRedirectDetails) | **POST** /domain/get-redirect-details |  |
| [**listDnssecRecords()**](DomainsApi.md#listDnssecRecords) | **POST** /domain/list-dnssec-records |  |
| [**listDomainRedirects()**](DomainsApi.md#listDomainRedirects) | **POST** /domain/list-redirects |  |
| [**listDomains()**](DomainsApi.md#listDomains) | **POST** /domain/list-domains |  |
| [**listDomainsRequiringData()**](DomainsApi.md#listDomainsRequiringData) | **POST** /domain/list-domains-requiring-data |  |
| [**modifyPrivateNameserver()**](DomainsApi.md#modifyPrivateNameserver) | **POST** /domain/modify-private-nameserver |  |
| [**registerPrivateNameserver()**](DomainsApi.md#registerPrivateNameserver) | **POST** /domain/register-private-nameserver |  |
| [**saveDomainRequiredData()**](DomainsApi.md#saveDomainRequiredData) | **POST** /domain/save-domain-required-data |  |
| [**suggestDomains()**](DomainsApi.md#suggestDomains) | **POST** /domain/suggest |  |
| [**updateDomainContacts()**](DomainsApi.md#updateDomainContacts) | **POST** /domain/update-domain-contacts |  |
| [**updateDomainLockStatus()**](DomainsApi.md#updateDomainLockStatus) | **POST** /domain/update-lock-status |  |
| [**updateDomainNameservers()**](DomainsApi.md#updateDomainNameservers) | **POST** /domain/update-nameservers |  |
| [**updateDomainSettings()**](DomainsApi.md#updateDomainSettings) | **POST** /domain/update-domain-settings |  |


## `addDnssecRecord()`

```php
addDnssecRecord($add_dnssec_record_request_content): \HostAfrica\SDK\Model\AddDnssecRecordResponseContent
```



Adds a DNSSEC DS record for an owned domain on supported registrars.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$add_dnssec_record_request_content = new \HostAfrica\SDK\Model\AddDnssecRecordRequestContent(); // \HostAfrica\SDK\Model\AddDnssecRecordRequestContent

try {
    $result = $apiInstance->addDnssecRecord($add_dnssec_record_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->addDnssecRecord: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **add_dnssec_record_request_content** | [**\HostAfrica\SDK\Model\AddDnssecRecordRequestContent**](../Model/AddDnssecRecordRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\AddDnssecRecordResponseContent**](../Model/AddDnssecRecordResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `addDomainRedirect()`

```php
addDomainRedirect($add_domain_redirect_request_content): \HostAfrica\SDK\Model\AddDomainRedirectResponseContent
```



Creates or updates HTTP redirect configuration for an owned domain. Upstream may create a DNS zone and point @/www A records at the redirector. If conflicting A records exist, retry with override=true after confirming via get-redirect-details. Redirect mode and preserve_path are derived from url: https://www.<domain>/ is bare-to-www (apex_to_www, preserve path); https://<domain>/ is www-to-bare (fixed, preserve path); any other http(s) URL is a fixed redirect that drops the path.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$add_domain_redirect_request_content = new \HostAfrica\SDK\Model\AddDomainRedirectRequestContent(); // \HostAfrica\SDK\Model\AddDomainRedirectRequestContent

try {
    $result = $apiInstance->addDomainRedirect($add_domain_redirect_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->addDomainRedirect: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **add_domain_redirect_request_content** | [**\HostAfrica\SDK\Model\AddDomainRedirectRequestContent**](../Model/AddDomainRedirectRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\AddDomainRedirectResponseContent**](../Model/AddDomainRedirectResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `checkDomainAvailability()`

```php
checkDomainAvailability($check_domain_availability_request_content): \HostAfrica\SDK\Model\CheckDomainAvailabilityResponseContent
```



Use to check availability/pricing for known domain names. Pass exactly one of domain or domains (comma-separated, max 20); API rejects both omitted or both set. Optional currency (default ZAR). Returns availability, prices, and an external register_url. Prefer suggest_domains for name ideas.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$check_domain_availability_request_content = new \HostAfrica\SDK\Model\CheckDomainAvailabilityRequestContent(); // \HostAfrica\SDK\Model\CheckDomainAvailabilityRequestContent

try {
    $result = $apiInstance->checkDomainAvailability($check_domain_availability_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->checkDomainAvailability: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **check_domain_availability_request_content** | [**\HostAfrica\SDK\Model\CheckDomainAvailabilityRequestContent**](../Model/CheckDomainAvailabilityRequestContent.md)|  | [optional] |

### Return type

[**\HostAfrica\SDK\Model\CheckDomainAvailabilityResponseContent**](../Model/CheckDomainAvailabilityResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteDnssecRecord()`

```php
deleteDnssecRecord($delete_dnssec_record_request_content): \HostAfrica\SDK\Model\DeleteDnssecRecordResponseContent
```



Removes a DNSSEC DS record from an owned domain on supported registrars.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$delete_dnssec_record_request_content = new \HostAfrica\SDK\Model\DeleteDnssecRecordRequestContent(); // \HostAfrica\SDK\Model\DeleteDnssecRecordRequestContent

try {
    $result = $apiInstance->deleteDnssecRecord($delete_dnssec_record_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->deleteDnssecRecord: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **delete_dnssec_record_request_content** | [**\HostAfrica\SDK\Model\DeleteDnssecRecordRequestContent**](../Model/DeleteDnssecRecordRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\DeleteDnssecRecordResponseContent**](../Model/DeleteDnssecRecordResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteDomainRedirect()`

```php
deleteDomainRedirect($delete_domain_redirect_request_content): \HostAfrica\SDK\Model\DeleteDomainRedirectResponseContent
```



Removes redirect configuration for an owned domain from the redirector service. DNS records and zones are not modified.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$delete_domain_redirect_request_content = new \HostAfrica\SDK\Model\DeleteDomainRedirectRequestContent(); // \HostAfrica\SDK\Model\DeleteDomainRedirectRequestContent

try {
    $result = $apiInstance->deleteDomainRedirect($delete_domain_redirect_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->deleteDomainRedirect: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **delete_domain_redirect_request_content** | [**\HostAfrica\SDK\Model\DeleteDomainRedirectRequestContent**](../Model/DeleteDomainRedirectRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\DeleteDomainRedirectResponseContent**](../Model/DeleteDomainRedirectResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deletePrivateNameserver()`

```php
deletePrivateNameserver($delete_private_nameserver_request_content): \HostAfrica\SDK\Model\DeletePrivateNameserverResponseContent
```



Deletes a private/child nameserver glue host for an owned domain.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$delete_private_nameserver_request_content = new \HostAfrica\SDK\Model\DeletePrivateNameserverRequestContent(); // \HostAfrica\SDK\Model\DeletePrivateNameserverRequestContent

try {
    $result = $apiInstance->deletePrivateNameserver($delete_private_nameserver_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->deletePrivateNameserver: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **delete_private_nameserver_request_content** | [**\HostAfrica\SDK\Model\DeletePrivateNameserverRequestContent**](../Model/DeletePrivateNameserverRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\DeletePrivateNameserverResponseContent**](../Model/DeletePrivateNameserverResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getDomain()`

```php
getDomain($get_domain_request_content): \HostAfrica\SDK\Model\GetDomainResponseContent
```



Gets details for an owned domain.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$get_domain_request_content = new \HostAfrica\SDK\Model\GetDomainRequestContent(); // \HostAfrica\SDK\Model\GetDomainRequestContent

try {
    $result = $apiInstance->getDomain($get_domain_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->getDomain: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **get_domain_request_content** | [**\HostAfrica\SDK\Model\GetDomainRequestContent**](../Model/GetDomainRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\GetDomainResponseContent**](../Model/GetDomainResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getDomainContacts()`

```php
getDomainContacts($get_domain_contacts_request_content): \HostAfrica\SDK\Model\GetDomainContactsResponseContent
```



Retrieves WHOIS contact information for an owned domain. Contact field names vary by TLD and registrar; use the returned structure when building custom contact update payloads.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$get_domain_contacts_request_content = new \HostAfrica\SDK\Model\GetDomainContactsRequestContent(); // \HostAfrica\SDK\Model\GetDomainContactsRequestContent

try {
    $result = $apiInstance->getDomainContacts($get_domain_contacts_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->getDomainContacts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **get_domain_contacts_request_content** | [**\HostAfrica\SDK\Model\GetDomainContactsRequestContent**](../Model/GetDomainContactsRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\GetDomainContactsResponseContent**](../Model/GetDomainContactsResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getDomainRedirectDetails()`

```php
getDomainRedirectDetails($get_domain_redirect_details_request_content): \HostAfrica\SDK\Model\GetDomainRedirectDetailsResponseContent
```



Retrieves redirect configuration and DNS readiness flags for an owned domain. Response includes optional mode/preserve_path on the redirect and DNS flags (uses_our_nameservers, zone_exists, https_ready, preflight_code, preflight_name) when upstream provides them.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$get_domain_redirect_details_request_content = new \HostAfrica\SDK\Model\GetDomainRedirectDetailsRequestContent(); // \HostAfrica\SDK\Model\GetDomainRedirectDetailsRequestContent

try {
    $result = $apiInstance->getDomainRedirectDetails($get_domain_redirect_details_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->getDomainRedirectDetails: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **get_domain_redirect_details_request_content** | [**\HostAfrica\SDK\Model\GetDomainRedirectDetailsRequestContent**](../Model/GetDomainRedirectDetailsRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\GetDomainRedirectDetailsResponseContent**](../Model/GetDomainRedirectDetailsResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listDnssecRecords()`

```php
listDnssecRecords($list_dnssec_records_request_content): \HostAfrica\SDK\Model\ListDnssecRecordsResponseContent
```



Lists DNSSEC DS records configured for an owned domain.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_dnssec_records_request_content = new \HostAfrica\SDK\Model\ListDnssecRecordsRequestContent(); // \HostAfrica\SDK\Model\ListDnssecRecordsRequestContent

try {
    $result = $apiInstance->listDnssecRecords($list_dnssec_records_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->listDnssecRecords: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_dnssec_records_request_content** | [**\HostAfrica\SDK\Model\ListDnssecRecordsRequestContent**](../Model/ListDnssecRecordsRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\ListDnssecRecordsResponseContent**](../Model/ListDnssecRecordsResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listDomainRedirects()`

```php
listDomainRedirects(): \HostAfrica\SDK\Model\ListDomainRedirectsResponseContent
```



Lists configured domain redirects for the authenticated client.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listDomainRedirects();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->listDomainRedirects: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\HostAfrica\SDK\Model\ListDomainRedirectsResponseContent**](../Model/ListDomainRedirectsResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listDomains()`

```php
listDomains(): \HostAfrica\SDK\Model\ListDomainsResponseContent
```



List all domains belonging to the authenticated client.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listDomains();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->listDomains: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\HostAfrica\SDK\Model\ListDomainsResponseContent**](../Model/ListDomainsResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listDomainsRequiringData()`

```php
listDomainsRequiringData(): \HostAfrica\SDK\Model\ListDomainsRequiringDataResponseContent
```



Lists domains belonging to the authenticated client that require additional registrar or contact data.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listDomainsRequiringData();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->listDomainsRequiringData: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\HostAfrica\SDK\Model\ListDomainsRequiringDataResponseContent**](../Model/ListDomainsRequiringDataResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `modifyPrivateNameserver()`

```php
modifyPrivateNameserver($modify_private_nameserver_request_content): \HostAfrica\SDK\Model\ModifyPrivateNameserverResponseContent
```



Modifies a private/child nameserver. Provide at least one of new_nameserver or new_ip_address. Some registrars (COZA/COCCA) require new_ip_address and reject hostname changes.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$modify_private_nameserver_request_content = new \HostAfrica\SDK\Model\ModifyPrivateNameserverRequestContent(); // \HostAfrica\SDK\Model\ModifyPrivateNameserverRequestContent

try {
    $result = $apiInstance->modifyPrivateNameserver($modify_private_nameserver_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->modifyPrivateNameserver: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **modify_private_nameserver_request_content** | [**\HostAfrica\SDK\Model\ModifyPrivateNameserverRequestContent**](../Model/ModifyPrivateNameserverRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\ModifyPrivateNameserverResponseContent**](../Model/ModifyPrivateNameserverResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `registerPrivateNameserver()`

```php
registerPrivateNameserver($register_private_nameserver_request_content): \HostAfrica\SDK\Model\RegisterPrivateNameserverResponseContent
```



Registers a private/child nameserver (glue host) under an owned domain. Requires available_features.private_nameservers on get-domain. Distinct from update-nameservers.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$register_private_nameserver_request_content = new \HostAfrica\SDK\Model\RegisterPrivateNameserverRequestContent(); // \HostAfrica\SDK\Model\RegisterPrivateNameserverRequestContent

try {
    $result = $apiInstance->registerPrivateNameserver($register_private_nameserver_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->registerPrivateNameserver: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **register_private_nameserver_request_content** | [**\HostAfrica\SDK\Model\RegisterPrivateNameserverRequestContent**](../Model/RegisterPrivateNameserverRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\RegisterPrivateNameserverResponseContent**](../Model/RegisterPrivateNameserverResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `saveDomainRequiredData()`

```php
saveDomainRequiredData($save_domain_required_data_request_content): \HostAfrica\SDK\Model\SaveDomainRequiredDataResponseContent
```



Saves additional registrar field values for a pending domain. Keys must match additionalFields[].name from list-domains-requiring-data.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$save_domain_required_data_request_content = new \HostAfrica\SDK\Model\SaveDomainRequiredDataRequestContent(); // \HostAfrica\SDK\Model\SaveDomainRequiredDataRequestContent

try {
    $result = $apiInstance->saveDomainRequiredData($save_domain_required_data_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->saveDomainRequiredData: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **save_domain_required_data_request_content** | [**\HostAfrica\SDK\Model\SaveDomainRequiredDataRequestContent**](../Model/SaveDomainRequiredDataRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\SaveDomainRequiredDataResponseContent**](../Model/SaveDomainRequiredDataResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `suggestDomains()`

```php
suggestDomains($suggest_domains_request_content): \HostAfrica\SDK\Model\SuggestDomainsResponseContent
```



Use for domain name ideas from a description. For specific domains, use check_domain_availability.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$suggest_domains_request_content = new \HostAfrica\SDK\Model\SuggestDomainsRequestContent(); // \HostAfrica\SDK\Model\SuggestDomainsRequestContent

try {
    $result = $apiInstance->suggestDomains($suggest_domains_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->suggestDomains: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **suggest_domains_request_content** | [**\HostAfrica\SDK\Model\SuggestDomainsRequestContent**](../Model/SuggestDomainsRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\SuggestDomainsResponseContent**](../Model/SuggestDomainsResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateDomainContacts()`

```php
updateDomainContacts($update_domain_contacts_request_content): \HostAfrica\SDK\Model\UpdateDomainContactsResponseContent
```



Updates WHOIS contact information for an owned domain. Each role (Registrant, Admin, Tech, Billing) uses a source type: owner (client profile), contact (saved WHMCS contact id), or custom (inline WHOIS fields). WHOIS values must be nested under fields; for owner and contact they are flattened upstream when present.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_domain_contacts_request_content = new \HostAfrica\SDK\Model\UpdateDomainContactsRequestContent(); // \HostAfrica\SDK\Model\UpdateDomainContactsRequestContent

try {
    $result = $apiInstance->updateDomainContacts($update_domain_contacts_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->updateDomainContacts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_domain_contacts_request_content** | [**\HostAfrica\SDK\Model\UpdateDomainContactsRequestContent**](../Model/UpdateDomainContactsRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\UpdateDomainContactsResponseContent**](../Model/UpdateDomainContactsResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateDomainLockStatus()`

```php
updateDomainLockStatus($update_domain_lock_status_request_content): \HostAfrica\SDK\Model\UpdateDomainLockStatusResponseContent
```



Sets the registrar transfer lock for an owned domain. When the account has 2FA enabled, upstream may return 403 until two_fa_code (or two_fa_backup) is supplied.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_domain_lock_status_request_content = new \HostAfrica\SDK\Model\UpdateDomainLockStatusRequestContent(); // \HostAfrica\SDK\Model\UpdateDomainLockStatusRequestContent

try {
    $result = $apiInstance->updateDomainLockStatus($update_domain_lock_status_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->updateDomainLockStatus: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_domain_lock_status_request_content** | [**\HostAfrica\SDK\Model\UpdateDomainLockStatusRequestContent**](../Model/UpdateDomainLockStatusRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\UpdateDomainLockStatusResponseContent**](../Model/UpdateDomainLockStatusResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateDomainNameservers()`

```php
updateDomainNameservers($update_domain_nameservers_request_content): \HostAfrica\SDK\Model\UpdateDomainNameserversResponseContent
```



Updates nameservers for an owned domain. ns1 and ns2 are required; ns3 through ns5 are optional.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_domain_nameservers_request_content = new \HostAfrica\SDK\Model\UpdateDomainNameserversRequestContent(); // \HostAfrica\SDK\Model\UpdateDomainNameserversRequestContent

try {
    $result = $apiInstance->updateDomainNameservers($update_domain_nameservers_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->updateDomainNameservers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_domain_nameservers_request_content** | [**\HostAfrica\SDK\Model\UpdateDomainNameserversRequestContent**](../Model/UpdateDomainNameserversRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\UpdateDomainNameserversResponseContent**](../Model/UpdateDomainNameserversResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateDomainSettings()`

```php
updateDomainSettings($update_domain_settings_request_content): \HostAfrica\SDK\Model\UpdateDomainSettingsResponseContent
```



Updates a single domain setting (auto-renew, ID protection, or paid addons). One setting per request.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_domain_settings_request_content = new \HostAfrica\SDK\Model\UpdateDomainSettingsRequestContent(); // \HostAfrica\SDK\Model\UpdateDomainSettingsRequestContent

try {
    $result = $apiInstance->updateDomainSettings($update_domain_settings_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->updateDomainSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_domain_settings_request_content** | [**\HostAfrica\SDK\Model\UpdateDomainSettingsRequestContent**](../Model/UpdateDomainSettingsRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\UpdateDomainSettingsResponseContent**](../Model/UpdateDomainSettingsResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
