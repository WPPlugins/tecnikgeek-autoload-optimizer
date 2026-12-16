=== Autoload Optimizer by TecnikGeek ===
Contributors: tecnikgeek
Donate link: https://pietrodefilippis.it/donazione/
Tags: autoload, database, performance, optimization, transients
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.3.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Find the autoloaded options that slow down every page, remove expired transients and turn autoload off where it is not needed.

== Description ==

WordPress reads all the options marked "autoload" on every single page, even when they are not needed. On a site that has been running for years, or that changed hosting, they easily grow to several megabytes, mostly left behind by plugins that are no longer installed. Every visit pays for them.

Autoload Optimizer shows you exactly what is loaded, how much it weighs and what you can safely do about it.

**What it does**

* Analyzes all the autoloaded options and shows their total number and size.
* Lists the 30 heaviest options, each with advice: *Safe*, *Check*, *Heavy* or *Do not touch*.
* Finds expired transients and removes them with one click.
* Turns off autoload for all transients, for options larger than 50 KB, or for a single option.
* Keeps a list of the options it turned off, so you can turn autoload back on with one click if something stops working.
* Deletes single options when you are sure they are orphans.
* Copies the analysis as text, ready to paste into an AI assistant, to find out which plugin each option belongs to.
* Supports the new autoload values introduced in WordPress 6.6 ("on", "auto", "auto-on").

**Safe by design**

* A warning to accept on first use and a confirmation for every change.
* WordPress core options (site URL, active plugins, rewrite rules, widgets, theme options and others) cannot be changed or deleted.
* Turning off autoload never deletes data, and it can always be undone.
* Only administrators can use it, and every request is protected by a nonce.
* No data leaves your site: the plugin makes no external requests.

**Languages**

The interface is in English and ready for translation on translate.wordpress.org.

== Installation ==

1. Install the plugin from the Plugins > Add New screen, or upload the `tecnikgeek-autoload-optimizer` folder to `/wp-content/plugins/`.
2. Activate it.
3. Open **Autoload Optimizer** in the admin menu, accept the warning and click **Analyze database**.

Make a backup of the database before deleting options.

== Frequently Asked Questions ==

= How much should autoload weigh? =

Below 800 KB you are fine, up to 1 MB is acceptable, beyond that you feel it on every page.

= Is it better to turn off autoload or to delete an option? =

Turning off autoload. The gain is the same, because the option is no longer read on every page, but the data stays: if a plugin needs it, it still finds it. Delete only orphan options of plugins that are no longer installed, and only after a backup.

= I turned off autoload for an option and something stopped working. =

Run the analysis again and use the list "Autoload turned off by this plugin" at the bottom of the page to turn it back on.

= Does the plugin send data anywhere? =

No. The analysis runs on your server. The "Copy the list for an AI analysis" button only copies text to your clipboard: you decide whether to paste it somewhere.

= Does it work on multisite? =

It works on the options table of the site where it is used. On a network, use it on each site separately.

== Screenshots ==

1. The analysis: number and size of the autoloaded options, expired transients, recoverable space.
2. The heaviest options, with advice and the buttons to turn off autoload or delete.
3. The list of the options turned off by the plugin, to turn them back on.
4. Every change asks for a confirmation.

== Changelog ==

= 1.3.1 =
* On WordPress.org the plugin is now called "Autoload Optimizer by TecnikGeek". No changes to the features.

= 1.3.0 =
* Longer prefix for every name, protected options checked without case, fallback for the autoload functions.

= 1.2.0 =
* First release on WordPress.org.
* New: turn off autoload for a single option, and a list to turn it back on.
* New: support for the autoload values of WordPress 6.6 and later. Before, options saved as "on" or "auto" were not counted.
* New: tables become cards on mobile.
* Changed: expired transients are removed with the WordPress core function.
* Removed: the box to run SQL queries by hand.
* Removed: every request to external servers.
* The interface is now in English and ready for translation.

= 1.1.14 =
* Last version distributed outside WordPress.org.

== Upgrade Notice ==

= 1.3.1 =
New plugin name, no changes to the features.

= 1.3.0 =
Longer prefix for every name, protected options checked without case, fallback for the autoload functions.

= 1.2.0 =
Counts autoloaded options correctly on WordPress 6.6 and later, and lets you turn autoload off and back on for a single option.
