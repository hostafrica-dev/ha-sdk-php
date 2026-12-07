# HostAfrica\SDK\HostingApi

Manage DirectAdmin hosting services — email, databases, cron, file manager, WordPress, subdomains, and site backups. Proxied via DirectAdmin MCP.

All URIs are relative to https://api.hostafrica.com, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**hostingCronList()**](HostingApi.md#hostingCronList) | **POST** /hosting/list-crons |  |
| [**hostingDatabasesCreate()**](HostingApi.md#hostingDatabasesCreate) | **POST** /hosting/create-database |  |
| [**hostingDatabasesCreateWithUser()**](HostingApi.md#hostingDatabasesCreateWithUser) | **POST** /hosting/create-database-with-user |  |
| [**hostingDatabasesGet()**](HostingApi.md#hostingDatabasesGet) | **POST** /hosting/get-database |  |
| [**hostingDatabasesList()**](HostingApi.md#hostingDatabasesList) | **POST** /hosting/list-databases |  |
| [**hostingDbUserCreate()**](HostingApi.md#hostingDbUserCreate) | **POST** /hosting/create-db-user |  |
| [**hostingDbUserGet()**](HostingApi.md#hostingDbUserGet) | **POST** /hosting/get-db-user |  |
| [**hostingDbUserList()**](HostingApi.md#hostingDbUserList) | **POST** /hosting/list-db-users |  |
| [**hostingDbUserListDatabases()**](HostingApi.md#hostingDbUserListDatabases) | **POST** /hosting/list-db-user-databases |  |
| [**hostingDbUserListForDatabase()**](HostingApi.md#hostingDbUserListForDatabase) | **POST** /hosting/list-db-users-for-database |  |
| [**hostingFilemanagerDownload()**](HostingApi.md#hostingFilemanagerDownload) | **POST** /hosting/download-file |  |
| [**hostingFilemanagerList()**](HostingApi.md#hostingFilemanagerList) | **POST** /hosting/list-files |  |
| [**hostingFilemanagerMkdir()**](HostingApi.md#hostingFilemanagerMkdir) | **POST** /hosting/create-directory |  |
| [**hostingFilemanagerStat()**](HostingApi.md#hostingFilemanagerStat) | **POST** /hosting/get-file-stat |  |
| [**hostingFilemanagerUpload()**](HostingApi.md#hostingFilemanagerUpload) | **POST** /hosting/upload-file |  |
| [**hostingPopCreate()**](HostingApi.md#hostingPopCreate) | **POST** /hosting/create-email |  |
| [**hostingPopList()**](HostingApi.md#hostingPopList) | **POST** /hosting/list-emails |  |
| [**hostingPopModify()**](HostingApi.md#hostingPopModify) | **POST** /hosting/update-email |  |
| [**hostingPopQuota()**](HostingApi.md#hostingPopQuota) | **POST** /hosting/get-email-quota |  |
| [**hostingSession()**](HostingApi.md#hostingSession) | **POST** /hosting/get-session |  |
| [**hostingSessionState()**](HostingApi.md#hostingSessionState) | **POST** /hosting/get-session-state |  |
| [**hostingSessionUserConfig()**](HostingApi.md#hostingSessionUserConfig) | **POST** /hosting/get-session-user-config |  |
| [**hostingSessionUserUsage()**](HostingApi.md#hostingSessionUserUsage) | **POST** /hosting/get-session-user-usage |  |
| [**hostingSiteBackupCreate()**](HostingApi.md#hostingSiteBackupCreate) | **POST** /hosting/create-site-backup |  |
| [**hostingSiteBackupList()**](HostingApi.md#hostingSiteBackupList) | **POST** /hosting/list-site-backups |  |
| [**hostingSubdomainCreate()**](HostingApi.md#hostingSubdomainCreate) | **POST** /hosting/create-subdomain |  |
| [**hostingSubdomainList()**](HostingApi.md#hostingSubdomainList) | **POST** /hosting/list-subdomains |  |
| [**hostingWordpressLocations()**](HostingApi.md#hostingWordpressLocations) | **POST** /hosting/list-wordpress-locations |  |
| [**hostingWordpressLocationsLocationIdConfig()**](HostingApi.md#hostingWordpressLocationsLocationIdConfig) | **POST** /hosting/get-wordpress-config |  |
| [**hostingWordpressLocationsLocationIdOptions()**](HostingApi.md#hostingWordpressLocationsLocationIdOptions) | **POST** /hosting/get-wordpress-options |  |
| [**hostingWordpressLocationsLocationIdUsers()**](HostingApi.md#hostingWordpressLocationsLocationIdUsers) | **POST** /hosting/list-wordpress-users |  |
| [**hostingWordpressLocationsLocationIdWordpress()**](HostingApi.md#hostingWordpressLocationsLocationIdWordpress) | **POST** /hosting/get-wordpress |  |


## `hostingCronList()`

```php
hostingCronList($hosting_cron_list_request_content): \HostAfrica\SDK\Model\HostingCronListResponseContent
```



List cron jobs for the current user. Returns schedule fields and job ids only — command text is omitted (L5). ``PATH`` is stripped. Returns: dict: Sanitised API response (``jobs[]`` + ``MAILTO``). Args: service_id: Hosting service id to act on.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_cron_list_request_content = new \HostAfrica\SDK\Model\HostingCronListRequestContent(); // \HostAfrica\SDK\Model\HostingCronListRequestContent

try {
    $result = $apiInstance->hostingCronList($hosting_cron_list_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingCronList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_cron_list_request_content** | [**\HostAfrica\SDK\Model\HostingCronListRequestContent**](../Model/HostingCronListRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingCronListResponseContent**](../Model/HostingCronListResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingDatabasesCreate()`

```php
hostingDatabasesCreate($hosting_databases_create_request_content): \HostAfrica\SDK\Model\HostingDatabasesCreateResponseContent
```



Create an empty MySQL database. Args: service_id: Hosting service id to act on. database (string): Database name (without username prefix if DA adds it) charset (string): Optional charset collation (string): Optional collation Returns: dict: API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_databases_create_request_content = new \HostAfrica\SDK\Model\HostingDatabasesCreateRequestContent(); // \HostAfrica\SDK\Model\HostingDatabasesCreateRequestContent

try {
    $result = $apiInstance->hostingDatabasesCreate($hosting_databases_create_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingDatabasesCreate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_databases_create_request_content** | [**\HostAfrica\SDK\Model\HostingDatabasesCreateRequestContent**](../Model/HostingDatabasesCreateRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingDatabasesCreateResponseContent**](../Model/HostingDatabasesCreateResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingDatabasesCreateWithUser()`

```php
hostingDatabasesCreateWithUser($hosting_databases_create_with_user_request_content): \HostAfrica\SDK\Model\HostingDatabasesCreateWithUserResponseContent
```



Create a MySQL database and user together. Success response omits address/unixSocket (L6). Without a password, the user gets a random one that is not returned and the user sets their own in the HostAfrica panel. Args: service_id: Hosting service id to act on. database (string): Database name dbuser (string): Optional DB username (defaults to database name) charset (string): Optional charset collation (string): Optional collation host_patterns (array): Optional host patterns (e.g. localhost, %) p

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_databases_create_with_user_request_content = new \HostAfrica\SDK\Model\HostingDatabasesCreateWithUserRequestContent(); // \HostAfrica\SDK\Model\HostingDatabasesCreateWithUserRequestContent

try {
    $result = $apiInstance->hostingDatabasesCreateWithUser($hosting_databases_create_with_user_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingDatabasesCreateWithUser: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_databases_create_with_user_request_content** | [**\HostAfrica\SDK\Model\HostingDatabasesCreateWithUserRequestContent**](../Model/HostingDatabasesCreateWithUserRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingDatabasesCreateWithUserResponseContent**](../Model/HostingDatabasesCreateWithUserResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingDatabasesGet()`

```php
hostingDatabasesGet($hosting_databases_get_request_content): \HostAfrica\SDK\Model\HostingDatabasesGetResponseContent
```



Get metadata for a single MySQL database. Args: service_id: Hosting service id to act on. database (string): Database name Returns: dict: API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_databases_get_request_content = new \HostAfrica\SDK\Model\HostingDatabasesGetRequestContent(); // \HostAfrica\SDK\Model\HostingDatabasesGetRequestContent

try {
    $result = $apiInstance->hostingDatabasesGet($hosting_databases_get_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingDatabasesGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_databases_get_request_content** | [**\HostAfrica\SDK\Model\HostingDatabasesGetRequestContent**](../Model/HostingDatabasesGetRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingDatabasesGetResponseContent**](../Model/HostingDatabasesGetResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingDatabasesList()`

```php
hostingDatabasesList($hosting_databases_list_request_content): \HostAfrica\SDK\Model\HostingDatabasesListResponseContent
```



List MySQL databases for the current user. Args: service_id: Hosting service id to act on. no_size (boolean): If true, skip computing database sizes Returns: dict: API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_databases_list_request_content = new \HostAfrica\SDK\Model\HostingDatabasesListRequestContent(); // \HostAfrica\SDK\Model\HostingDatabasesListRequestContent

try {
    $result = $apiInstance->hostingDatabasesList($hosting_databases_list_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingDatabasesList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_databases_list_request_content** | [**\HostAfrica\SDK\Model\HostingDatabasesListRequestContent**](../Model/HostingDatabasesListRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingDatabasesListResponseContent**](../Model/HostingDatabasesListResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingDbUserCreate()`

```php
hostingDbUserCreate($hosting_db_user_create_request_content): \HostAfrica\SDK\Model\HostingDbUserCreateResponseContent
```



Create a MySQL database user. Without a password, the user gets a random one that is not returned and the user sets their own in the HostAfrica panel. Args: service_id: Hosting service id to act on. dbuser (string): Database username host_patterns (array): Optional host patterns (localhost, %, IPs) Returns: dict: API response from DirectAdmin, plus a ``note`` when the password was generated.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_db_user_create_request_content = new \HostAfrica\SDK\Model\HostingDbUserCreateRequestContent(); // \HostAfrica\SDK\Model\HostingDbUserCreateRequestContent

try {
    $result = $apiInstance->hostingDbUserCreate($hosting_db_user_create_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingDbUserCreate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_db_user_create_request_content** | [**\HostAfrica\SDK\Model\HostingDbUserCreateRequestContent**](../Model/HostingDbUserCreateRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingDbUserCreateResponseContent**](../Model/HostingDbUserCreateResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingDbUserGet()`

```php
hostingDbUserGet($hosting_db_user_get_request_content): \HostAfrica\SDK\Model\HostingDbUserGetResponseContent
```



Get a single MySQL database user. Args: service_id: Hosting service id to act on. dbuser (string): Database username Returns: dict: API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_db_user_get_request_content = new \HostAfrica\SDK\Model\HostingDbUserGetRequestContent(); // \HostAfrica\SDK\Model\HostingDbUserGetRequestContent

try {
    $result = $apiInstance->hostingDbUserGet($hosting_db_user_get_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingDbUserGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_db_user_get_request_content** | [**\HostAfrica\SDK\Model\HostingDbUserGetRequestContent**](../Model/HostingDbUserGetRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingDbUserGetResponseContent**](../Model/HostingDbUserGetResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingDbUserList()`

```php
hostingDbUserList($hosting_db_user_list_request_content): \HostAfrica\SDK\Model\HostingDbUserListResponseContent
```



List MySQL database users for the current account. Args: service_id: Hosting service id to act on. include_temporary (boolean): Include temporary users Returns: dict: API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_db_user_list_request_content = new \HostAfrica\SDK\Model\HostingDbUserListRequestContent(); // \HostAfrica\SDK\Model\HostingDbUserListRequestContent

try {
    $result = $apiInstance->hostingDbUserList($hosting_db_user_list_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingDbUserList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_db_user_list_request_content** | [**\HostAfrica\SDK\Model\HostingDbUserListRequestContent**](../Model/HostingDbUserListRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingDbUserListResponseContent**](../Model/HostingDbUserListResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingDbUserListDatabases()`

```php
hostingDbUserListDatabases($hosting_db_user_list_databases_request_content): \HostAfrica\SDK\Model\HostingDbUserListDatabasesResponseContent
```



List databases a user can access. Args: service_id: Hosting service id to act on. dbuser (string): Database username Returns: dict: API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_db_user_list_databases_request_content = new \HostAfrica\SDK\Model\HostingDbUserListDatabasesRequestContent(); // \HostAfrica\SDK\Model\HostingDbUserListDatabasesRequestContent

try {
    $result = $apiInstance->hostingDbUserListDatabases($hosting_db_user_list_databases_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingDbUserListDatabases: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_db_user_list_databases_request_content** | [**\HostAfrica\SDK\Model\HostingDbUserListDatabasesRequestContent**](../Model/HostingDbUserListDatabasesRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingDbUserListDatabasesResponseContent**](../Model/HostingDbUserListDatabasesResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingDbUserListForDatabase()`

```php
hostingDbUserListForDatabase($hosting_db_user_list_for_database_request_content): \HostAfrica\SDK\Model\HostingDbUserListForDatabaseResponseContent
```



List users attached to a database. Args: service_id: Hosting service id to act on. database (string): Database name include_temporary (boolean): Include temporary users Returns: dict: API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_db_user_list_for_database_request_content = new \HostAfrica\SDK\Model\HostingDbUserListForDatabaseRequestContent(); // \HostAfrica\SDK\Model\HostingDbUserListForDatabaseRequestContent

try {
    $result = $apiInstance->hostingDbUserListForDatabase($hosting_db_user_list_for_database_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingDbUserListForDatabase: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_db_user_list_for_database_request_content** | [**\HostAfrica\SDK\Model\HostingDbUserListForDatabaseRequestContent**](../Model/HostingDbUserListForDatabaseRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingDbUserListForDatabaseResponseContent**](../Model/HostingDbUserListForDatabaseResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingFilemanagerDownload()`

```php
hostingFilemanagerDownload($hosting_filemanager_download_request_content): \HostAfrica\SDK\Model\HostingFilemanagerDownloadResponseContent
```



Read a site file inside public_html or private_html (including domains/<domain>/public_html), size-capped for MCP. Only HTML, CSS, JS, JSON, XML, SVG, text and Markdown files, PHP under wp-content/themes or wp-content/plugins, .htaccess, .user.ini, php.ini, error_log and debug.log can be read. Other PHP (web-root configs, includes, connection files) is panel only. Files elsewhere in the home directory, binary files, private keys, credential/config files and any text containing passwords, keys or

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_filemanager_download_request_content = new \HostAfrica\SDK\Model\HostingFilemanagerDownloadRequestContent(); // \HostAfrica\SDK\Model\HostingFilemanagerDownloadRequestContent

try {
    $result = $apiInstance->hostingFilemanagerDownload($hosting_filemanager_download_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingFilemanagerDownload: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_filemanager_download_request_content** | [**\HostAfrica\SDK\Model\HostingFilemanagerDownloadRequestContent**](../Model/HostingFilemanagerDownloadRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingFilemanagerDownloadResponseContent**](../Model/HostingFilemanagerDownloadResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingFilemanagerList()`

```php
hostingFilemanagerList($hosting_filemanager_list_request_content): \HostAfrica\SDK\Model\HostingFilemanagerListResponseContent
```



List directory contents in the user's home-chrooted file manager. Args: service_id: Hosting service id to act on. path (string): Directory path relative to home (default '.') query (string): Optional name filter limit (integer): Optional max entries offset (integer): Optional offset for pagination Returns: dict: API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_filemanager_list_request_content = new \HostAfrica\SDK\Model\HostingFilemanagerListRequestContent(); // \HostAfrica\SDK\Model\HostingFilemanagerListRequestContent

try {
    $result = $apiInstance->hostingFilemanagerList($hosting_filemanager_list_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingFilemanagerList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_filemanager_list_request_content** | [**\HostAfrica\SDK\Model\HostingFilemanagerListRequestContent**](../Model/HostingFilemanagerListRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingFilemanagerListResponseContent**](../Model/HostingFilemanagerListResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingFilemanagerMkdir()`

```php
hostingFilemanagerMkdir($hosting_filemanager_mkdir_request_content): \HostAfrica\SDK\Model\HostingFilemanagerMkdirResponseContent
```



Create a directory (including missing parents) inside public_html or private_html (including domains/<domain>/public_html). Args: service_id: Hosting service id to act on. path (string): Directory path relative to home Returns: dict: API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_filemanager_mkdir_request_content = new \HostAfrica\SDK\Model\HostingFilemanagerMkdirRequestContent(); // \HostAfrica\SDK\Model\HostingFilemanagerMkdirRequestContent

try {
    $result = $apiInstance->hostingFilemanagerMkdir($hosting_filemanager_mkdir_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingFilemanagerMkdir: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_filemanager_mkdir_request_content** | [**\HostAfrica\SDK\Model\HostingFilemanagerMkdirRequestContent**](../Model/HostingFilemanagerMkdirRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingFilemanagerMkdirResponseContent**](../Model/HostingFilemanagerMkdirResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingFilemanagerStat()`

```php
hostingFilemanagerStat($hosting_filemanager_stat_request_content): \HostAfrica\SDK\Model\HostingFilemanagerStatResponseContent
```



Get info about a file or directory inside public_html or private_html (including domains/<domain>/public_html). Args: service_id: Hosting service id to act on. path (string): Path relative to home Returns: dict: API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_filemanager_stat_request_content = new \HostAfrica\SDK\Model\HostingFilemanagerStatRequestContent(); // \HostAfrica\SDK\Model\HostingFilemanagerStatRequestContent

try {
    $result = $apiInstance->hostingFilemanagerStat($hosting_filemanager_stat_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingFilemanagerStat: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_filemanager_stat_request_content** | [**\HostAfrica\SDK\Model\HostingFilemanagerStatRequestContent**](../Model/HostingFilemanagerStatRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingFilemanagerStatResponseContent**](../Model/HostingFilemanagerStatResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingFilemanagerUpload()`

```php
hostingFilemanagerUpload($hosting_filemanager_upload_request_content): \HostAfrica\SDK\Model\HostingFilemanagerUploadResponseContent
```



Upload a new static site file (size-capped). Provide text content or base64. Only static files (HTML, CSS, JS, images, fonts, text, JSON, XML, PDF, audio/video) can be uploaded, and only into public_html or private_html (including domains/<domain>/public_html). Hidden files, scripts the server could run, PHP code, server-side includes, and directory-index names (index.*, default.*) are refused; the user uploads those in the HostAfrica panel. Existing files are never overwritten. Args: service_id

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_filemanager_upload_request_content = new \HostAfrica\SDK\Model\HostingFilemanagerUploadRequestContent(); // \HostAfrica\SDK\Model\HostingFilemanagerUploadRequestContent

try {
    $result = $apiInstance->hostingFilemanagerUpload($hosting_filemanager_upload_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingFilemanagerUpload: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_filemanager_upload_request_content** | [**\HostAfrica\SDK\Model\HostingFilemanagerUploadRequestContent**](../Model/HostingFilemanagerUploadRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingFilemanagerUploadResponseContent**](../Model/HostingFilemanagerUploadResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingPopCreate()`

```php
hostingPopCreate($hosting_pop_create_request_content): \HostAfrica\SDK\Model\HostingPopCreateResponseContent
```



Create an email (POP) account. Without a password, the account gets a random one that is not returned and the user sets their own in the HostAfrica panel. Reserved addresses (admin, administrator, webmaster, hostmaster, postmaster, abuse, root, security) can only be created in the HostAfrica panel. Args: service_id: Hosting service id to act on. domain (string): Domain name user (string): Local part of the email address quota (integer): Quota in megabytes; 0 for unlimited limit (integer): Option

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_pop_create_request_content = new \HostAfrica\SDK\Model\HostingPopCreateRequestContent(); // \HostAfrica\SDK\Model\HostingPopCreateRequestContent

try {
    $result = $apiInstance->hostingPopCreate($hosting_pop_create_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingPopCreate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_pop_create_request_content** | [**\HostAfrica\SDK\Model\HostingPopCreateRequestContent**](../Model/HostingPopCreateRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingPopCreateResponseContent**](../Model/HostingPopCreateResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingPopList()`

```php
hostingPopList($hosting_pop_list_request_content): \HostAfrica\SDK\Model\HostingPopListResponseContent
```



List email (POP) accounts for a domain. Args: service_id: Hosting service id to act on. domain (string): Domain name (e.g. example.com) full (boolean): If true, return full_list with quota/usage; otherwise names only Returns: dict: Structured account list (full_list) or API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_pop_list_request_content = new \HostAfrica\SDK\Model\HostingPopListRequestContent(); // \HostAfrica\SDK\Model\HostingPopListRequestContent

try {
    $result = $apiInstance->hostingPopList($hosting_pop_list_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingPopList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_pop_list_request_content** | [**\HostAfrica\SDK\Model\HostingPopListRequestContent**](../Model/HostingPopListRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingPopListResponseContent**](../Model/HostingPopListResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingPopModify()`

```php
hostingPopModify($hosting_pop_modify_request_content): \HostAfrica\SDK\Model\HostingPopModifyResponseContent
```



Modify an email account quota or send limit. DirectAdmin requires the quota on every change. To change only the send limit, pass the account's current quota from api_pop_list ('unlimited' there means 0). Password changes and renames are not available here; the user does both in the HostAfrica panel (S36). Args: service_id: Hosting service id to act on. domain (string): Domain name user (string): Local part quota (string): Quota in megabytes; 0 for unlimited limit (integer): Optional daily send l

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_pop_modify_request_content = new \HostAfrica\SDK\Model\HostingPopModifyRequestContent(); // \HostAfrica\SDK\Model\HostingPopModifyRequestContent

try {
    $result = $apiInstance->hostingPopModify($hosting_pop_modify_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingPopModify: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_pop_modify_request_content** | [**\HostAfrica\SDK\Model\HostingPopModifyRequestContent**](../Model/HostingPopModifyRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingPopModifyResponseContent**](../Model/HostingPopModifyResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingPopQuota()`

```php
hostingPopQuota($hosting_pop_quota_request_content): \HostAfrica\SDK\Model\HostingPopQuotaResponseContent
```



Get detailed quota usage for a single email account. Args: service_id: Hosting service id to act on. domain (string): Domain name user (string): Local part of the email address (e.g. bob for bob@domain) Returns: dict: API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_pop_quota_request_content = new \HostAfrica\SDK\Model\HostingPopQuotaRequestContent(); // \HostAfrica\SDK\Model\HostingPopQuotaRequestContent

try {
    $result = $apiInstance->hostingPopQuota($hosting_pop_quota_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingPopQuota: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_pop_quota_request_content** | [**\HostAfrica\SDK\Model\HostingPopQuotaRequestContent**](../Model/HostingPopQuotaRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingPopQuotaResponseContent**](../Model/HostingPopQuotaResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingSession()`

```php
hostingSession($hosting_session_request_content): \HostAfrica\SDK\Model\HostingSessionResponseContent
```



Get current session info (username, role, and selected domain only). Returns: dict: Sanitised API response from DirectAdmin. Args: service_id: Hosting service id to act on.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_session_request_content = new \HostAfrica\SDK\Model\HostingSessionRequestContent(); // \HostAfrica\SDK\Model\HostingSessionRequestContent

try {
    $result = $apiInstance->hostingSession($hosting_session_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingSession: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_session_request_content** | [**\HostAfrica\SDK\Model\HostingSessionRequestContent**](../Model/HostingSessionRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingSessionResponseContent**](../Model/HostingSessionResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingSessionState()`

```php
hostingSessionState($hosting_session_state_request_content): \HostAfrica\SDK\Model\HostingSessionStateResponseContent
```



Get server state (username, domain, and message/ticket counts only). Returns: dict: Sanitised API response from DirectAdmin. Args: service_id: Hosting service id to act on.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_session_state_request_content = new \HostAfrica\SDK\Model\HostingSessionStateRequestContent(); // \HostAfrica\SDK\Model\HostingSessionStateRequestContent

try {
    $result = $apiInstance->hostingSessionState($hosting_session_state_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingSessionState: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_session_state_request_content** | [**\HostAfrica\SDK\Model\HostingSessionStateRequestContent**](../Model/HostingSessionStateRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingSessionStateResponseContent**](../Model/HostingSessionStateResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingSessionUserConfig()`

```php
hostingSessionUserConfig($hosting_session_user_config_request_content): \HostAfrica\SDK\Model\HostingSessionUserConfigResponseContent
```



Current user config (identity, feature flags, and resource limits only). Returns: dict: Sanitised API response from DirectAdmin. Args: service_id: Hosting service id to act on.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_session_user_config_request_content = new \HostAfrica\SDK\Model\HostingSessionUserConfigRequestContent(); // \HostAfrica\SDK\Model\HostingSessionUserConfigRequestContent

try {
    $result = $apiInstance->hostingSessionUserConfig($hosting_session_user_config_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingSessionUserConfig: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_session_user_config_request_content** | [**\HostAfrica\SDK\Model\HostingSessionUserConfigRequestContent**](../Model/HostingSessionUserConfigRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingSessionUserConfigResponseContent**](../Model/HostingSessionUserConfigResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingSessionUserUsage()`

```php
hostingSessionUserUsage($hosting_session_user_usage_request_content): \HostAfrica\SDK\Model\HostingSessionUserUsageResponseContent
```



Get user's usage (quota and limit counters only). Returns: dict: Sanitised API response from DirectAdmin. Args: service_id: Hosting service id to act on.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_session_user_usage_request_content = new \HostAfrica\SDK\Model\HostingSessionUserUsageRequestContent(); // \HostAfrica\SDK\Model\HostingSessionUserUsageRequestContent

try {
    $result = $apiInstance->hostingSessionUserUsage($hosting_session_user_usage_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingSessionUserUsage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_session_user_usage_request_content** | [**\HostAfrica\SDK\Model\HostingSessionUserUsageRequestContent**](../Model/HostingSessionUserUsageRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingSessionUserUsageResponseContent**](../Model/HostingSessionUserUsageResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingSiteBackupCreate()`

```php
hostingSiteBackupCreate($hosting_site_backup_create_request_content): \HostAfrica\SDK\Model\HostingSiteBackupCreateResponseContent
```



Create a site backup (at most once per 15 minutes per service). Args: service_id: Hosting service id to act on. domain (string): Domain (required by DA) items (array): Backup components to include (domain, subdomain, email, forwarder, autoresponder, vacation, list, emailsettings, ftp, ftpsettings, database). Defaults to all. Returns: dict: API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_site_backup_create_request_content = new \HostAfrica\SDK\Model\HostingSiteBackupCreateRequestContent(); // \HostAfrica\SDK\Model\HostingSiteBackupCreateRequestContent

try {
    $result = $apiInstance->hostingSiteBackupCreate($hosting_site_backup_create_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingSiteBackupCreate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_site_backup_create_request_content** | [**\HostAfrica\SDK\Model\HostingSiteBackupCreateRequestContent**](../Model/HostingSiteBackupCreateRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingSiteBackupCreateResponseContent**](../Model/HostingSiteBackupCreateResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingSiteBackupList()`

```php
hostingSiteBackupList($hosting_site_backup_list_request_content): \HostAfrica\SDK\Model\HostingSiteBackupListResponseContent
```



List available site backup files for the user. Args: service_id: Hosting service id to act on. domain (string): Domain (required by DA; does not filter the file list) Returns: dict: API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_site_backup_list_request_content = new \HostAfrica\SDK\Model\HostingSiteBackupListRequestContent(); // \HostAfrica\SDK\Model\HostingSiteBackupListRequestContent

try {
    $result = $apiInstance->hostingSiteBackupList($hosting_site_backup_list_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingSiteBackupList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_site_backup_list_request_content** | [**\HostAfrica\SDK\Model\HostingSiteBackupListRequestContent**](../Model/HostingSiteBackupListRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingSiteBackupListResponseContent**](../Model/HostingSiteBackupListResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingSubdomainCreate()`

```php
hostingSubdomainCreate($hosting_subdomain_create_request_content): \HostAfrica\SDK\Model\HostingSubdomainCreateResponseContent
```



Create a subdomain. Args: service_id: Hosting service id to act on. domain (string): Parent domain (e.g. example.com) subdomain (string): Subdomain label only (e.g. www, blog) Returns: dict: API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_subdomain_create_request_content = new \HostAfrica\SDK\Model\HostingSubdomainCreateRequestContent(); // \HostAfrica\SDK\Model\HostingSubdomainCreateRequestContent

try {
    $result = $apiInstance->hostingSubdomainCreate($hosting_subdomain_create_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingSubdomainCreate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_subdomain_create_request_content** | [**\HostAfrica\SDK\Model\HostingSubdomainCreateRequestContent**](../Model/HostingSubdomainCreateRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingSubdomainCreateResponseContent**](../Model/HostingSubdomainCreateResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingSubdomainList()`

```php
hostingSubdomainList($hosting_subdomain_list_request_content): \HostAfrica\SDK\Model\HostingSubdomainListResponseContent
```



List subdomains of one domain on this service. There is no 'all domains' listing; call once per domain (domains come from api_session / api_session_state ``selectedDomain``). Args: service_id: Hosting service id to act on. domain (string): Parent domain on this service (e.g. example.com) Returns: dict: API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_subdomain_list_request_content = new \HostAfrica\SDK\Model\HostingSubdomainListRequestContent(); // \HostAfrica\SDK\Model\HostingSubdomainListRequestContent

try {
    $result = $apiInstance->hostingSubdomainList($hosting_subdomain_list_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingSubdomainList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_subdomain_list_request_content** | [**\HostAfrica\SDK\Model\HostingSubdomainListRequestContent**](../Model/HostingSubdomainListRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingSubdomainListResponseContent**](../Model/HostingSubdomainListResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingWordpressLocations()`

```php
hostingWordpressLocations($hosting_wordpress_locations_request_content): \HostAfrica\SDK\Model\HostingWordpressLocationsResponseContent
```



Returns list of known wordpress installations and potential installation locations. Args: service_id: Hosting service id to act on. domain (string): Filter locations by domain name, sub-domains are not accepted Returns: dict: Sanitised API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_wordpress_locations_request_content = new \HostAfrica\SDK\Model\HostingWordpressLocationsRequestContent(); // \HostAfrica\SDK\Model\HostingWordpressLocationsRequestContent

try {
    $result = $apiInstance->hostingWordpressLocations($hosting_wordpress_locations_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingWordpressLocations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_wordpress_locations_request_content** | [**\HostAfrica\SDK\Model\HostingWordpressLocationsRequestContent**](../Model/HostingWordpressLocationsRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingWordpressLocationsResponseContent**](../Model/HostingWordpressLocationsResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingWordpressLocationsLocationIdConfig()`

```php
hostingWordpressLocationsLocationIdConfig($hosting_wordpress_locations_location_id_config_request_content): \HostAfrica\SDK\Model\HostingWordpressLocationsLocationIdConfigResponseContent
```



Retrieve wordpress database configuration for a single installation. Returns database name and table prefix only — never passwords or host/user (L9/S7). Args: service_id: Hosting service id to act on. location_id (string): WordPress location ID Returns: dict: Sanitised API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_wordpress_locations_location_id_config_request_content = new \HostAfrica\SDK\Model\HostingWordpressLocationsLocationIdConfigRequestContent(); // \HostAfrica\SDK\Model\HostingWordpressLocationsLocationIdConfigRequestContent

try {
    $result = $apiInstance->hostingWordpressLocationsLocationIdConfig($hosting_wordpress_locations_location_id_config_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingWordpressLocationsLocationIdConfig: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_wordpress_locations_location_id_config_request_content** | [**\HostAfrica\SDK\Model\HostingWordpressLocationsLocationIdConfigRequestContent**](../Model/HostingWordpressLocationsLocationIdConfigRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingWordpressLocationsLocationIdConfigResponseContent**](../Model/HostingWordpressLocationsLocationIdConfigResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingWordpressLocationsLocationIdOptions()`

```php
hostingWordpressLocationsLocationIdOptions($hosting_wordpress_locations_location_id_options_request_content): \HostAfrica\SDK\Model\HostingWordpressLocationsLocationIdOptionsResponseContent
```



Retrieve selected wordpress options for a single installation. Returns a small allowlist (blogname, siteurl, home, template, stylesheet) — not the full wp_options dump (L9). Args: service_id: Hosting service id to act on. location_id (string): WordPress location ID Returns: dict: Sanitised API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_wordpress_locations_location_id_options_request_content = new \HostAfrica\SDK\Model\HostingWordpressLocationsLocationIdOptionsRequestContent(); // \HostAfrica\SDK\Model\HostingWordpressLocationsLocationIdOptionsRequestContent

try {
    $result = $apiInstance->hostingWordpressLocationsLocationIdOptions($hosting_wordpress_locations_location_id_options_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingWordpressLocationsLocationIdOptions: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_wordpress_locations_location_id_options_request_content** | [**\HostAfrica\SDK\Model\HostingWordpressLocationsLocationIdOptionsRequestContent**](../Model/HostingWordpressLocationsLocationIdOptionsRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingWordpressLocationsLocationIdOptionsResponseContent**](../Model/HostingWordpressLocationsLocationIdOptionsResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingWordpressLocationsLocationIdUsers()`

```php
hostingWordpressLocationsLocationIdUsers($hosting_wordpress_locations_location_id_users_request_content): \HostAfrica\SDK\Model\HostingWordpressLocationsLocationIdUsersResponseContent
```



Retrieve wordpress user accounts (id, login, roles only — no email/PII). Args: service_id: Hosting service id to act on. location_id (string): WordPress location ID Returns: dict: Sanitised API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_wordpress_locations_location_id_users_request_content = new \HostAfrica\SDK\Model\HostingWordpressLocationsLocationIdUsersRequestContent(); // \HostAfrica\SDK\Model\HostingWordpressLocationsLocationIdUsersRequestContent

try {
    $result = $apiInstance->hostingWordpressLocationsLocationIdUsers($hosting_wordpress_locations_location_id_users_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingWordpressLocationsLocationIdUsers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_wordpress_locations_location_id_users_request_content** | [**\HostAfrica\SDK\Model\HostingWordpressLocationsLocationIdUsersRequestContent**](../Model/HostingWordpressLocationsLocationIdUsersRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingWordpressLocationsLocationIdUsersResponseContent**](../Model/HostingWordpressLocationsLocationIdUsersResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hostingWordpressLocationsLocationIdWordpress()`

```php
hostingWordpressLocationsLocationIdWordpress($hosting_wordpress_locations_location_id_wordpress_request_content): \HostAfrica\SDK\Model\HostingWordpressLocationsLocationIdWordpressResponseContent
```



Retrieve information about a single WordPress installation (public metadata only). Args: service_id: Hosting service id to act on. location_id (string): WordPress location ID Returns: dict: Sanitised API response from DirectAdmin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: BearerAuth
$config = HostAfrica\SDK\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new HostAfrica\SDK\Api\HostingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hosting_wordpress_locations_location_id_wordpress_request_content = new \HostAfrica\SDK\Model\HostingWordpressLocationsLocationIdWordpressRequestContent(); // \HostAfrica\SDK\Model\HostingWordpressLocationsLocationIdWordpressRequestContent

try {
    $result = $apiInstance->hostingWordpressLocationsLocationIdWordpress($hosting_wordpress_locations_location_id_wordpress_request_content);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling HostingApi->hostingWordpressLocationsLocationIdWordpress: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hosting_wordpress_locations_location_id_wordpress_request_content** | [**\HostAfrica\SDK\Model\HostingWordpressLocationsLocationIdWordpressRequestContent**](../Model/HostingWordpressLocationsLocationIdWordpressRequestContent.md)|  | |

### Return type

[**\HostAfrica\SDK\Model\HostingWordpressLocationsLocationIdWordpressResponseContent**](../Model/HostingWordpressLocationsLocationIdWordpressResponseContent.md)

### Authorization

[BearerAuth](../../README.md#BearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
