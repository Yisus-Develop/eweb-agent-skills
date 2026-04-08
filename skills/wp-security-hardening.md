---
name: wp-security-hardening
description: "Workflow for low-level WordPress security hardening, including anti-enumeration, server-level blocks, and REST API protection."
category: security-workflow-bundle
risk: safe
source: personal
date_added: "2026-04-08"
---

# WordPress Security Hardening Workflow (Elite Standard)

## Overview
This workflow defines the "Elite Standard" for WordPress security hardening at the infrastructure and application levels. It focuses on reducing the attack surface by blocking scanners (like WPScan), preventing data leakage, and enforcing strict access controls without breaking authenticated agency connections (REST API/FTP).

## When to Use This Workflow
- During initial site deployment or migration to the Vault.
- After a security audit detects "open doors" or information leaks.
- When configuring production sites behind proxies like Cloudflare.
- To prevent user, plugin, and theme enumeration.

## 🛠️ Phase 1: Server-Level Hardening (.htaccess)

### Actions
1. **Block Author Enumeration:** Prevent guessing usernames via `/?author=N`.
2. **Restrict Sensitive Files:** Deny access to `readme.html`, `license.txt`, `wp-config.php`, `error_log`, etc.
3. **Disable Directory Browsing:** Ensure `Options -Indexes` is active.
4. **Clean HTTP Headers:** Remove `X-Powered-By` and other server disclosure headers.

### Standard Snippet (.htaccess)
```apache
# --- WP SECURITY HARDENING ---
<IfModule mod_rewrite.c>
RewriteEngine On
# Block Author Enumeration
RewriteCond %{QUERY_STRING} author=\d [NC]
RewriteRule ^ - [F,L]
</IfModule>

# Block access to sensitive files
<FilesMatch "^(readme\.html|license\.txt|wp-config\.php|error_log|web\.config|php\.ini|\.htaccess)$">
    Order allow,deny
    Deny from all
</FilesMatch>

# Disable directory browsing
Options -Indexes

# Hide sensitive headers
<IfModule mod_headers.c>
    Header unset X-Powered-By
    Header always unset X-Powered-By
</IfModule>
# --- END SECURITY HARDENING ---
```

---

## 🛡️ Phase 2: Application Hardening (mu-plugins)

### Actions
1. **Secure REST API:** Block `/wp/v2/users` for non-authenticated requests.
2. **Remove Footprints:** Strip `wp_generator` and other version tags.
3. **Disable XML-RPC:** Prevent brute force and pingback attacks.
4. **Header Protection:** Use PHP to enforce security headers as a second layer.

### Standard Snippet (mu-plugins/vault-shield.php)
```php
<?php
/**
 * Plugin Name: Vault Security Shield
 * Description: Low-level security hardening (Anti-Enumeration & Footprint Removal).
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// 1. Block REST API User Enumeration for anonymous users
add_filter( 'rest_endpoints', function( $endpoints ) {
    if ( isset( $endpoints['/wp/v2/users'] ) && ! is_user_logged_in() ) {
        unset( $endpoints['/wp/v2/users'] );
    }
    return $endpoints;
} );

// 2. Remove WP Version footprints
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// 3. Disable XML-RPC
add_filter( 'xmlrpc_enabled', '__return_false' );

// 4. Force 403 on sensitive files via PHP (Secondary Layer)
add_action( 'init', function() {
    if ( preg_match( '/(license\.txt|readme\.html|error_log)/i', $_SERVER['REQUEST_URI'] ) ) {
        status_header( 403 );
        die( 'Access Forbidden' );
    }
} );
```

---

## 📋 SOP: Security Validation Checklist

1. **[ ] External Scan:** Run `wpscan --url [URL] --enumerate u` and verify it fails to find users.
2. **[ ] File Access:** Attempt to load `[URL]/license.txt` and verify it returns a 403.
3. **[ ] Author Redirect:** Load `[URL]/?author=1` and verify it is blocked or redirected.
4. **[ ] REST Integrity:** Verify that `curl -u user:pass [URL]/wp-json/wp/v2/users/me` still works for authenticated agency tools.
5. **[ ] Header Check:** Inspect headers via `curl -I [URL]` and ensure `X-Powered-By` is absent.

## Related Skills
- `wordpress-plugin-dev` - Core development rules.
- `wp-rest-api` - Managing API connections.
- `wp-project-triage` - Initial site inspection.
