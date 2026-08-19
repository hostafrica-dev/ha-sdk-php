# # VpsDetailsResponse

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**message** | **string** | Status message |
**vm_info** | [**\HostAfrica\SDK\Model\VpsVmInfo**](VpsVmInfo.md) |  |
**cpu** | [**\HostAfrica\SDK\Model\VpsCpuInfo**](VpsCpuInfo.md) |  |
**memory** | [**\HostAfrica\SDK\Model\VpsMemoryInfo**](VpsMemoryInfo.md) |  |
**disk** | [**\HostAfrica\SDK\Model\VpsDiskInfo**](VpsDiskInfo.md) |  |
**network_rate** | [**\HostAfrica\SDK\Model\VpsNetworkRate**](VpsNetworkRate.md) |  | [optional]
**ip_addresses** | [**\HostAfrica\SDK\Model\VpsIpAddressDetail[]**](VpsIpAddressDetail.md) | List of IP addresses assigned to the VPS, including subnet, gateway, and MAC |
**credentials** | [**\HostAfrica\SDK\Model\VpsCredentials**](VpsCredentials.md) |  |
**available_features** | [**\HostAfrica\SDK\Model\VpsAvailableFeatures**](VpsAvailableFeatures.md) |  |
**os_info** | [**\HostAfrica\SDK\Model\VpsOsInfo**](VpsOsInfo.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
