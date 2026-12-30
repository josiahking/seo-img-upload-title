=== JosiaLab Image Metadata Cleaner ===
Contributors: josiahchinedu
Tags: image metadata, image title, alt text, media library
Tested up to: 7.2
Requires at least: 6.9
Requires PHP: 7.4
Stable tag: 0.2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Cleans and standardizes image attachment titles on upload, with an option to use the cleaned title as alt text when an image has no alt text.

== Description ==

JosiaLab Image Metadata Cleaner standardizes image attachment titles when images are uploaded. It removes common camera and upload prefixes, replaces separators with spaces, and can remove standalone numbers and collapse extra spaces.

Configure these options under **Settings > JosiaLab Image Metadata Cleaner**. The plugin can also fill missing alt text with the cleaned title. It does not change existing alt text. Since a title does not necessarily describe an image accurately, review generated alt text for accessibility.

The cleanup runs on new image uploads; existing Media Library images are not processed.

= Docs and support =

For documentation or support, email josiahaccounts@gmail.com.

= Privacy notices =

With the default configuration, this plugin, in itself, does not:

* track users by stealth;
* send any data to external servers;
* use cookies.

The plugin updates image attachment titles and, if enabled, fills missing alt text in your WordPress database.

== Installation ==

1. Upload the entire `josialab-image-metadata-cleaner` folder to the `/wp-content/plugins/` directory.
1. Activate the plugin through the **Plugins** screen (**Plugins > Installed Plugins**).
1. Go to **Settings > JosiaLab Image Metadata Cleaner** to configure the cleanup options.

== Frequently Asked Questions ==

Do you have questions or issues? Email josiahaccounts@gmail.com.

== Changelog ==

= 0.2.0 =

* Updated the plugin name, slug-related metadata, and documentation.
* Added more camera/device properties capture.

= 0.1.0 =

* Initial release
