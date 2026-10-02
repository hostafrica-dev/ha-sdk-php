# # DnsRecordMutationRecord

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Record line from get-dns-zone-details (positive integer string); required for edit and delete | [optional]
**name** | **string** | Record host/name (e.g. @, www, mail); required for add | [optional]
**type** | **string** | Record type (e.g. A, AAAA, CNAME, MX, TXT, NS, SRV); required for add | [optional]
**content** | **string** | Primary record value; required for add and edit. Meaning depends on type — see DnsRecordInfo | [optional]
**ttl** | **int** | Time-to-live in seconds; defaults to 3600 on add when omitted | [optional]
**priority** | **int** | MX preference when type is MX; SRV priority when type is SRV | [optional]
**weight** | **int** | SRV weight when type is SRV | [optional]
**port** | **int** | SRV port when type is SRV; required for add and edit when type is SRV | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
