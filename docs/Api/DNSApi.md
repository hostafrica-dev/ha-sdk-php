# HostAfrica\SDK\DNSApi

Manage reverse DNS (rDNS) records that map IP addresses assigned to your services back to hostnames.

All URIs are relative to https://api.hostafrica.com, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**addDnsRecord()**](DNSApi.md#addDnsRecord) | **POST** /dns/add-record |  |
| [**createDnsZone()**](DNSApi.md#createDnsZone) | **POST** /dns/create-zone |  |
| [**createRdnsRecord()**](DNSApi.md#createRdnsRecord) | **POST** /dns/create-rdns-record |  |
| [**deleteDnsRecord()**](DNSApi.md#deleteDnsRecord) | **POST** /dns/delete-record |  |
| [**deleteDnsZone()**](DNSApi.md#deleteDnsZone) | **POST** /dns/delete-zone |  |
| [**deleteRdnsRecord()**](DNSApi.md#deleteRdnsRecord) | **POST** /dns/delete-rdns-record |  |
| [**editDnsRecord()**](DNSApi.md#editDnsRecord) | **POST** /dns/edit-record |  |
| [**editRdnsRecord()**](DNSApi.md#editRdnsRecord) | **POST** /dns/edit-rdns-record |  |
| [**getDnsZoneDetails()**](DNSApi.md#getDnsZoneDetails) | **POST** /dns/get-zone |  |
| [**listDnsCreateCandidates()**](DNSApi.md#listDnsCreateCandidates) | **POST** /dns/list-create-candidates |  |
| [**listDnsZones()**](DNSApi.md#listDnsZones) | **POST** /dns/list-zones |  |
| [**listRdnsRecords()**](DNSApi.md#listRdnsRecords) | **POST** /dns/list-rdns-records |  |


## `addDnsRecord()`

```php
addDnsRecord($add_dns_record_request_content): \HostAfrica\SDK\Model\AddDnsRecordResponseContent
```



Adds a DNS record to a zone. Legacy callers pass zone_id only (DNS Manager v1). For DirectAdmin, pass backend=directadmin with domain_id; upstream v2 receives domain_id and record only.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DNSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$add_dns_record_request_content = new \HostAfrica\SDK\Model\AddDnsRecordRequestContent(); // \HostAfrica\SDK\Model\AddDnsRecordRequestContent

try {
    $result = $apiInstance->addDnsRecord($add_dns_record_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DNSApi->addDnsRecord: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **add_dns_record_request_content** | [**\HostAfrica\SDK\Model\AddDnsRecordRequestContent**](../Model/AddDnsRecordRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\AddDnsRecordResponseContent**](../Model/AddDnsRecordResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createDnsZone()`

```php
createDnsZone($create_dns_zone_request_content): \HostAfrica\SDK\Model\CreateDnsZoneResponseContent
```



Creates a DNS zone for an owned domain. Prefer list-dns-create-candidates first. domain_id and zone_ip are required. Also send service_id from hosting_id when the domain has linked hosting or backend will be directadmin. Optional type/relid select the DNS package (relid from create-candidates); otherwise upstream picks the first eligible package. Do not send zone_id — the zone does not exist yet.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DNSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_dns_zone_request_content = new \HostAfrica\SDK\Model\CreateDnsZoneRequestContent(); // \HostAfrica\SDK\Model\CreateDnsZoneRequestContent

try {
    $result = $apiInstance->createDnsZone($create_dns_zone_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DNSApi->createDnsZone: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_dns_zone_request_content** | [**\HostAfrica\SDK\Model\CreateDnsZoneRequestContent**](../Model/CreateDnsZoneRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\CreateDnsZoneResponseContent**](../Model/CreateDnsZoneResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createRdnsRecord()`

```php
createRdnsRecord($create_rdns_record_request_content): \HostAfrica\SDK\Model\CreateRdnsRecordResponseContent
```



Creates (or upserts) a PTR record for the authenticated client. If the client already owns a PTR for the same (serverid, ip) it is updated in place; if another client owns it a 409 is returned.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DNSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_rdns_record_request_content = new \HostAfrica\SDK\Model\CreateRdnsRecordRequestContent(); // \HostAfrica\SDK\Model\CreateRdnsRecordRequestContent

try {
    $result = $apiInstance->createRdnsRecord($create_rdns_record_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DNSApi->createRdnsRecord: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_rdns_record_request_content** | [**\HostAfrica\SDK\Model\CreateRdnsRecordRequestContent**](../Model/CreateRdnsRecordRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\CreateRdnsRecordResponseContent**](../Model/CreateRdnsRecordResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteDnsRecord()`

```php
deleteDnsRecord($delete_dns_record_request_content): \HostAfrica\SDK\Model\DeleteDnsRecordResponseContent
```



Deletes a DNS record from a zone. Legacy callers pass zone_id only (DNS Manager v1). For DirectAdmin, pass backend=directadmin with domain_id; upstream v2 receives domain_id and record only.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DNSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$delete_dns_record_request_content = new \HostAfrica\SDK\Model\DeleteDnsRecordRequestContent(); // \HostAfrica\SDK\Model\DeleteDnsRecordRequestContent

try {
    $result = $apiInstance->deleteDnsRecord($delete_dns_record_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DNSApi->deleteDnsRecord: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **delete_dns_record_request_content** | [**\HostAfrica\SDK\Model\DeleteDnsRecordRequestContent**](../Model/DeleteDnsRecordRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\DeleteDnsRecordResponseContent**](../Model/DeleteDnsRecordResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteDnsZone()`

```php
deleteDnsZone($delete_dns_zone_request_content): \HostAfrica\SDK\Model\DeleteDnsZoneResponseContent
```



Deletes a live DNS Manager zone (all records). zone_id from list-dns-zones is required. Optional domain_id/service_id are forwarded when present. DirectAdmin rows with null zone_id are not supported by upstream deletezone.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DNSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$delete_dns_zone_request_content = new \HostAfrica\SDK\Model\DeleteDnsZoneRequestContent(); // \HostAfrica\SDK\Model\DeleteDnsZoneRequestContent

try {
    $result = $apiInstance->deleteDnsZone($delete_dns_zone_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DNSApi->deleteDnsZone: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **delete_dns_zone_request_content** | [**\HostAfrica\SDK\Model\DeleteDnsZoneRequestContent**](../Model/DeleteDnsZoneRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\DeleteDnsZoneResponseContent**](../Model/DeleteDnsZoneResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteRdnsRecord()`

```php
deleteRdnsRecord($delete_rdns_record_request_content): \HostAfrica\SDK\Model\DeleteRdnsRecordResponseContent
```



Deletes a PTR (rDNS) record owned by the authenticated client

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DNSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$delete_rdns_record_request_content = new \HostAfrica\SDK\Model\DeleteRdnsRecordRequestContent(); // \HostAfrica\SDK\Model\DeleteRdnsRecordRequestContent

try {
    $result = $apiInstance->deleteRdnsRecord($delete_rdns_record_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DNSApi->deleteRdnsRecord: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **delete_rdns_record_request_content** | [**\HostAfrica\SDK\Model\DeleteRdnsRecordRequestContent**](../Model/DeleteRdnsRecordRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\DeleteRdnsRecordResponseContent**](../Model/DeleteRdnsRecordResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `editDnsRecord()`

```php
editDnsRecord($edit_dns_record_request_content): \HostAfrica\SDK\Model\EditDnsRecordResponseContent
```



Edits a DNS record in a zone. Legacy callers pass zone_id only (DNS Manager v1). For DirectAdmin, pass backend=directadmin with domain_id; upstream v2 receives domain_id and record only.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DNSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$edit_dns_record_request_content = new \HostAfrica\SDK\Model\EditDnsRecordRequestContent(); // \HostAfrica\SDK\Model\EditDnsRecordRequestContent

try {
    $result = $apiInstance->editDnsRecord($edit_dns_record_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DNSApi->editDnsRecord: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **edit_dns_record_request_content** | [**\HostAfrica\SDK\Model\EditDnsRecordRequestContent**](../Model/EditDnsRecordRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\EditDnsRecordResponseContent**](../Model/EditDnsRecordResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `editRdnsRecord()`

```php
editRdnsRecord($edit_rdns_record_request_content): \HostAfrica\SDK\Model\EditRdnsRecordResponseContent
```



Updates the hostname and optional TTL of a PTR (rDNS) record owned by the authenticated client. The record_id remains valid after the call.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DNSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$edit_rdns_record_request_content = new \HostAfrica\SDK\Model\EditRdnsRecordRequestContent(); // \HostAfrica\SDK\Model\EditRdnsRecordRequestContent

try {
    $result = $apiInstance->editRdnsRecord($edit_rdns_record_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DNSApi->editRdnsRecord: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **edit_rdns_record_request_content** | [**\HostAfrica\SDK\Model\EditRdnsRecordRequestContent**](../Model/EditRdnsRecordRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\EditRdnsRecordResponseContent**](../Model/EditRdnsRecordResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getDnsZoneDetails()`

```php
getDnsZoneDetails($get_dns_zone_details_request_content): \HostAfrica\SDK\Model\GetDnsZoneDetailsResponseContent
```



Retrieves DNS zone details and records for an owned domain. Omit backend for the legacy DNS Manager (v1) path; set backend from list-dns-zones to route DirectAdmin zones to v2.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DNSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$get_dns_zone_details_request_content = new \HostAfrica\SDK\Model\GetDnsZoneDetailsRequestContent(); // \HostAfrica\SDK\Model\GetDnsZoneDetailsRequestContent

try {
    $result = $apiInstance->getDnsZoneDetails($get_dns_zone_details_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DNSApi->getDnsZoneDetails: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **get_dns_zone_details_request_content** | [**\HostAfrica\SDK\Model\GetDnsZoneDetailsRequestContent**](../Model/GetDnsZoneDetailsRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\GetDnsZoneDetailsResponseContent**](../Model/GetDnsZoneDetailsResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listDnsCreateCandidates()`

```php
listDnsCreateCandidates(): \HostAfrica\SDK\Model\ListDnsCreateCandidatesResponseContent
```



Lists domains and services eligible for new DNS zone creation.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DNSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listDnsCreateCandidates();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DNSApi->listDnsCreateCandidates: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\HostAfrica\SDK\Model\ListDnsCreateCandidatesResponseContent**](../Model/ListDnsCreateCandidatesResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listDnsZones()`

```php
listDnsZones(): \HostAfrica\SDK\Model\ListDnsZonesResponseContent
```



Lists DNS zones belonging to the authenticated client. Use each row's ids on later calls: domain_id preferred; zone_id for dns_manager record/zone mutations; hosting_id as service_id when domain_id is null (hosting-only zone).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DNSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listDnsZones();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DNSApi->listDnsZones: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\HostAfrica\SDK\Model\ListDnsZonesResponseContent**](../Model/ListDnsZonesResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listRdnsRecords()`

```php
listRdnsRecords(): \HostAfrica\SDK\Model\ListRdnsRecordsResponseContent
```



Lists all rDNS (PTR) records and available services for the authenticated client

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\DNSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listRdnsRecords();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DNSApi->listRdnsRecords: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\HostAfrica\SDK\Model\ListRdnsRecordsResponseContent**](../Model/ListRdnsRecordsResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
