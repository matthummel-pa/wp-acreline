=== Acreline Installer ===
Contributors: matthummel
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Installs the free Acreline theme without uploading the theme zip, so your host's upload size limit never gets in the way.

== Description ==

The Acreline theme zip is about 14 MB because it ships its compiled assets and framework, so the host needs no Composer or npm. Some hosts cap uploads at 2 MB or 8 MB and reject it.

This plugin is tiny. Upload it (Plugins → Add New → Upload Plugin) and activate it, then press Install Acreline on Appearance → Install Acreline. WordPress downloads acreline-free.zip from the official GitHub release, server to server, and unpacks it into wp-content/themes/acreline. No file goes through your browser.

Before it installs anything, it checks that the site runs PHP 8.3+ and WordPress 6.6+, which Acreline needs.

Once Acreline is active you can delete this plugin. Theme updates arrive in Dashboard → Updates.

Bought Acreline Pro? Install the free theme here, activate it, then enter your license key under Appearance → Account.

== Privacy ==

The plugin contacts github.com only when you press Install Acreline, to download the theme zip. Like every WordPress download, the request carries WordPress's standard user agent (WordPress version and site address). Nothing else is sent. The download is trusted the same way WordPress trusts any update: over HTTPS from the official wp-acreline GitHub release.

== Changelog ==

= 1.0.0 =
* First release.
