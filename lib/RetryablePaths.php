<?php
// AUTO-GENERATED — do not edit manually.
// Re-run `make sdk-php` (or `make sdk-all`) to update.
// Source of truth: @readonly annotations in hostafrica-api.smithy

namespace HostAfrica\SDK;

class RetryablePaths
{
    /** @var array<string, true> */
    private static array $paths = [
        '/hosting/list-crons' => true,
        '/hosting/get-database' => true,
        '/hosting/list-databases' => true,
        '/hosting/get-db-user' => true,
        '/hosting/list-db-users' => true,
        '/hosting/list-db-user-databases' => true,
        '/hosting/list-db-users-for-database' => true,
        '/hosting/download-file' => true,
        '/hosting/list-files' => true,
        '/hosting/get-file-stat' => true,
        '/hosting/list-emails' => true,
        '/hosting/get-email-quota' => true,
        '/hosting/get-session' => true,
        '/hosting/get-session-state' => true,
        '/hosting/get-session-user-config' => true,
        '/hosting/get-session-user-usage' => true,
        '/hosting/list-site-backups' => true,
        '/hosting/list-subdomains' => true,
        '/hosting/list-wordpress-locations' => true,
        '/hosting/get-wordpress-config' => true,
        '/hosting/get-wordpress-options' => true,
        '/hosting/list-wordpress-users' => true,
        '/hosting/get-wordpress' => true,
        '/vps/list-vps-services' => true,
        '/vps/get-details' => true,
        '/vps/get-encrypted-password' => true,
        '/vps/get-config' => true,
        '/vps/novnc-console' => true,
        '/vps/list-backups' => true,
        '/vps/list-backup-schedules' => true,
        '/vps/list-snapshot-jobs' => true,
        '/vps/list-snapshots' => true,
        '/vps/list-firewall-rules' => true,
        '/vps/list-power-tasks' => true,
        '/vps/list-notifications' => true,
        '/vps/list-isos' => true,
        '/vps/list-reinstall-images' => true,
        '/vps/get-catalogue' => true,
        '/vps/validate-pricing' => true,
        '/vps/list-orders' => true,
        '/billing/list-invoices' => true,
        '/billing/get-invoice-details' => true,
        '/dns/list-rdns-records' => true,
        '/domain/check-availability' => true,
        '/domain/suggest' => true,
        '/domain/list-domains' => true,
        '/domain/list-domains-requiring-data' => true,
        '/domain/get-domain' => true,
        '/domain/get-domain-contacts' => true,
        '/dns/list-zones' => true,
        '/dns/list-create-candidates' => true,
        '/dns/get-zone' => true,
        '/domain/list-redirects' => true,
        '/domain/get-redirect-details' => true,
        '/domain/list-dnssec-records' => true,
        '/hmail/list-hmail-services' => true,
        '/hmail/list-hmail-accounts' => true,
        '/hmail/get-hmail-quota' => true,
        '/hmail/get-hmail-service-info' => true,
        '/hmail/list-hmail-aliases' => true,
        '/hmail/list-hmail-forwarders' => true,
        '/hmail/get-hmail-connection-info' => true,
    ];

    public static function isRetryable(string $path): bool
    {
        return isset(self::$paths[$path]);
    }
}
