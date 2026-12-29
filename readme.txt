=== WP Post Popup ===
Contributors: allurewebsolutions
Tags: modal, popup, lightbox, post modal, page popup
Donate link: https://allurewebsolutions.com/product/donation
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 3.8.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Turn any page / post / external page into a popup instantly!

== Description ==

Turn any page / post / external page into a popup instantly!

Perfect for showing basic content pages without redirecting a user to the page.

See the plugin in action: [https://demo.tastewp.com/wp-post-modal](https://demo.tastewp.com/wp-post-modal)

== Features ==

* Loads only `the_content()` field — excludes header, footer, sidebars, etc.
* Optionally load custom fields using a custom page template ([See Documentation](https://allurewebsolutions.com/open-wordpress-post-modal-without-plugin#customize))
* Trigger popup on page load using a URL parameter
* A page can have multiple popup links
* Scroll to a specified anchor once the popup opens
* Show external pages in a popup
* Show only a specific section from an external page
* Works with shortcodes and plugins, including Contact Form 7, BuddyPress, and WPBakery Page Builder
* Dynamically change URL in address bar to that of the popped-up page
* Toggle simple styling
* Visual Editor button for easy popup link creation
* Set a breakpoint below which the page will load normally instead of a popup

== Useful Links ==

* [Demo Site](https://wp-post-modal.allureprojects.com/)
* [Demo of the Admin Panel](https://demo.tastewp.com/wp-post-modal)
* [Contact us for feedback and bug reports](https://allurewebsolutions.com/contact)
* [Guidelines for submitting a support request](https://allurewebsolutions.com/open-wordpress-post-modal-without-plugin#support)

== Installation ==

1. Upload `wp-post-modal.zip` to the `/wp-content/plugins/` directory and extract, or install via the WordPress Plugins screen.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Add the class `modal-link` to open the `href` of that link in a modal window.

== Frequently Asked Questions ==

= Where is the documentation? =
[See Documentation](https://wp-post-modal.allureprojects.com/documentation)

= Will these Popups be blocked by an Ad Blocker? =
They will not because these aren't "popups" in the sense of an ad. The plugin renders a modal section on your page that stays hidden until triggered.

= Where does the content of the popup come from? =
The content can come from any web page. If it is from a post or page (or any public custom post type) on your site, it will be the content from the WordPress editor (or a custom template) without header, footer, or sidebars. If it is from another website, you can load it via iframe or define a target container ID.

= How is the popup triggered? =
[See Documentation](https://wp-post-modal.allureprojects.com/documentation)

= Can I use anchor links? =
Yes, you can add an anchor to the end of your URL (for internally linked pages) and the popup will scroll to the position of the anchor.

= Using a custom div ID =
You can change the default site-wide div ID in the plugin settings. Alternatively, override the div ID per link by adding `data-div="DIVID"` to your modal links.

= What if my External Page isn't loading? =
If your external page is blocked by CORS, use the [iFrame method](https://wp-post-modal.allureprojects.com/documentation).

There are two ways to use the iframe method:

1. Add the class `iframe` to your `modal-link` to selectively use the iframe method.
2. Turn on the iframe method in the plugin settings to make all external links use the iframe method.

= Can I change the look of the trigger link? =
Absolutely. You can turn it into a button like `<a class="modal-link" href="https://example.com/privacy-policy/">Our Privacy Policy</a>` or wrap an image.

= How do I change the look of the popup itself? What settings are available? =
[See Documentation](https://wp-post-modal.allureprojects.com/documentation)

= Can I have multiple popups on one page? =
Yes, you can have as many as you like.

== Screenshots ==

1. How the modal looks with simple text page content
2. Style the popup within the WP Customizer
3. Available plugin settings
4. Easily insert popup link with custom button in Visual Editor

== Changelog ==

= 3.8.0 =
* Security: Fixed CVE-2023-4808 (Admin+ Stored XSS via admin settings) by implementing all missing `register_setting()` sanitization callbacks and replacing `html_entity_decode(esc_html(...))` with proper context-aware escaping (`esc_attr`, `esc_html`, `wp_kses`).
* Tested up to WordPress 7.2 and PHP 8.6.
* Fixed PHP 8.2+ dynamic property deprecation and checkbox default states on fresh installs.
* Fixed broken styling example image URL (`plugins_url()` argument order).
* Hardened REST API endpoint (`/wp-post-modal/v1/any-post-type`) to query only public post types, sanitize the slug argument, and safely handle missing posts without PHP 8 warnings.
* Removed uncached remote admin notice and secured admin notice dismissal with nonce verification, capability checks, and permanent dismissal.
* Fixed `wrap_content()` to return `$content` instead of `false` when empty, and fixed activation redirect handling.
* Updated frontend JavaScript: removed defunct `cors-anywhere` global prefilter, replaced removed `Event.path` API, fixed focus-trap event listener leak, restricted URL-parameter loading to same-origin URLs, and safely constructed iframes.
* Replaced external hotlinked TinyMCE button icon with a built-in Dashicon and escaped TinyMCE output.
* Preserved user settings on deactivation and added full option cleanup in `uninstall.php`.

= 3.7.3 =
* WordPress 6.2 support.

= 3.7.2 =
* WordPress 6.1 support.

= 3.7.1 =
* Bug fix.

= 3.7.0 =
* Security fixes.

= 3.6.3 =
* Minor fix.

= 3.6.2 =
* Namespaced modal class.

= 3.6.1 =
* Fixed modal close in Firefox.

= 3.6.0 =
* Added plugin setting for custom modal link class.

= 3.5.8 =
* Bug fix.

= 3.5.7 =
* Bug fix.

= 3.5.6 =
* Bug fix.

= 3.5.5 =
* Bug fix.

= 3.5.4 =
* Made all links clickable in popup (images, heading tags, etc.).

= 3.5.3 =
* Updated how admin notices are dismissed.

= 3.5.2 =
* Minor bug fixes.

= 3.5.1 =
* Added redirection upon plugin activation.

= 3.5.0 =
* Enabled opening consecutive popups and minor bug fixes.

= 3.4.2 =
* Minor update to allow targeting of nested modal-links.

= 3.4.1 =
* Added aria label on modal wrapper.

= 3.4.0 =
* Added accessibility support for modal.

= 3.3.1 =
* Added plugin setting to disable native content wrapping.

= 3.3.0 =
* Added filter for changing default wrapping div id.

= 3.2.6 =
* Added data-div functionality for internal popups.

= 3.2.5 =
* Fixed bug with popup being empty.

= 3.2.4 =
* Added setting for disabling body scrolling.

= 3.2.3 =
* Disabled popup for IE11.

= 3.2.2 =
* Fixed custom templates to work with URL parameter.

= 3.2.1 =
* Minor bug fix.

= 3.2.0 =
* Added setting for container ID, fixed minor JS bug, fixed bug with notifications.

= 3.1.0 =
* Added setting to toggle loading animation.

= 3.0.1 =
* Fixed scrolling bug.

= 3.0.0 =
* Many improvements in plugin code.

= 2.2.0 =
* Added functionality to update URL in address bar.

= 2.1.10 =
* Allow preceding forward slash on anchor links, check if modal is open before running close modal function on window click.

= 2.1.9 =
* Refactored post with anchor functionality.

= 2.1.8 =
* Minor fix to move body to previously scrolled position after popup is closed with port number.

= 2.1.7 =
* Changed slide down effect to fade in, prevented body scrolling when popup is open, recognize development URLs.

= 2.1.6 =
* Added support for anchor links and open with modal through URL.

= 2.1.5 =
* Added iframe method for loading more complicated external pages.

= 2.1.4 =
* Made Visual Editor button optional in plugin settings, improved error handling in ajax requests, refactored admin notice dismissal.

= 2.1.3 =
* Minor styling fixes.

= 2.1.2 =
* Close popup with Esc key.

= 2.1.1 =
* Updated remote admin notice functionality.

= 2.1.0 =
* Added legacy method with fallback, admin notices, remote notice, added support for BuddyPress profiles.

= 2.0.5 =
* Fixed link when only slug is used.

= 2.0.4 =
* Works with all custom post types.

= 2.0.3 =
* Bug fix when Visual Composer is active.

= 2.0.2 =
* Minor styling fixes.

= 2.0.1 =
* AJAX method for loading external content.

= 2.0.0 =
* New plugin settings, insert popup button in Visual Editor, refactored to use WP REST API.

= 1.4.2 =
* Added click outside modal functionality.

= 1.4.1 =
* Bug fix.

= 1.4.0 =
* Added color overlay.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 3.8.0 =
Updated for WordPress 7.2 and PHP 8+, with critical settings-save, security, REST API, admin notice, and frontend JavaScript fixes.
