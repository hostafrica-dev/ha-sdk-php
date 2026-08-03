# # DomainDetail

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**domain_id** | **string** | Domain service id |
**type** | **string** | Domain operation type (e.g. Register, Transfer) |
**domain** | **string** | Fully qualified domain name |
**sld** | **string** | Second-level domain label (e.g. dandelyn) | [optional]
**tld** | **string** | Top-level domain including dot (e.g. .co.za) | [optional]
**status** | **string** | Domain status (e.g. Active, Expired, Cancelled) |
**period** | **int** | Registration or billing period in years |
**registrationdate** | **string** | Registration timestamp from upstream (ISO 8601) | [optional]
**donotrenew** | **int** | Renewal flag: 0 &#x3D; renew, 1 &#x3D; do not renew |
**id_protection** | **int** | WHOIS privacy enabled: 0 &#x3D; off, 1 &#x3D; on |
**id_protection_supported** | **bool** | Whether the TLD supports ID protection |
**firstpaymentamount** | **string** | First payment amount as a decimal string | [optional]
**recurringamount** | **string** | Recurring amount as a decimal string (e.g. \&quot;149.99\&quot;) |
**dnsmanagement** | **bool** | Whether DNS management addon is currently enabled | [optional]
**emailforwarding** | **bool** | Whether email forwarding addon is currently enabled | [optional]
**is_premium** | **bool** | Whether the domain is premium | [optional]
**lock_status** | **string** | Registrar lock status (e.g. locked, unlocked, unavailable) | [optional]
**grace_period** | **int** | Grace period length in days | [optional]
**redemption_period** | **int** | Redemption period length in days | [optional]
**grace_period_fee** | **int** | Grace period renewal fee | [optional]
**redemption_period_fee** | **int** | Redemption period renewal fee | [optional]
**in_grace** | **bool** | Whether the domain is currently in grace period | [optional]
**in_redemption** | **bool** | Whether the domain is currently in redemption period | [optional]
**expirydate** | **string** | Domain expiry date (YYYY-MM-DD or ISO 8601 from upstream) | [optional]
**nextinvoicedate** | **string** | Next invoice date (YYYY-MM-DD or ISO 8601 from upstream) | [optional]
**nextduedate** | **string** | Next due date (YYYY-MM-DD or ISO 8601 from upstream) | [optional]
**available_features** | [**\HostAfrica\SDK\Model\DomainAvailableFeatures**](DomainAvailableFeatures.md) |  | [optional]
**domain_nameservers** | **string[]** | Currently applied nameserver hostnames | [optional]
**default_nameservers** | **string[]** | Default nameserver hostnames for this domain/product | [optional]
**ns_changing** | **string** | Nameserver change state (e.g. own, pending) | [optional]
**has_hosting** | [**\HostAfrica\SDK\Model\DomainHostingLink**](DomainHostingLink.md) |  | [optional]
**has_dns_manager_zone** | **bool** | Whether a DNS Manager zone exists for this domain name |
**expiry_countdown** | [**\HostAfrica\SDK\Model\DomainExpiryCountdown**](DomainExpiryCountdown.md) |  | [optional]
**evaluation** | **mixed** | Domain evaluator result when enabled; null when unavailable | [optional]
**domain_evaluation_available** | **bool** | Whether domain evaluation is available for this domain/account | [optional]
**has_redirect** | **mixed** | Configured redirect details when present; null when none | [optional]
**no_epp** | **bool** | True when EPP/auth code retrieval is disabled for this domain | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
