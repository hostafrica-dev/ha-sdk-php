# # DnsRecordInfo

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Record identifier | [optional]
**name** | **string** | Record host/name (e.g. @, www, mail) | [optional]
**type** | **string** | Record type (e.g. A, AAAA, CNAME, MX, TXT, NS, SRV) | [optional]
**content** | **string** | Primary record value: IP address (A/AAAA), hostname (CNAME/NS/MX/SRV), or text (TXT) | [optional]
**ttl** | **int** | Time-to-live in seconds | [optional]
**priority** | **int** | MX preference when type is MX; SRV priority when type is SRV | [optional]
**weight** | **int** | SRV weight when type is SRV | [optional]
**port** | **int** | SRV port when type is SRV | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
