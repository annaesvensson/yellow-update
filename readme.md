# Update 1.0.9

Install, update and uninstall extensions. Extension for Yellow. Developed by Anna Svensson.

<p align="center"><img src="screenshot.png" alt="Screenshot" /></p>

## How to install extensions

You can download extensions as ZIP files and copy them into your `system/extensions` folder. Do not unzip ZIP files, leave them unchanged. Open your website in a web browser and click "Reload". You can also install extensions at the [command line](https://github.com/annaesvensson/yellow-install#how-to-use-the-command-line). Open a terminal window. Go to your installation folder, where the file `yellow.php` is. Type `php yellow.php install` followed by more arguments.

There are [maintained extensions](https://github.com/annaesvensson?tab=repositories&type=public&sort=name), these are always kept up to date. There are also experimental extensions on [Codeberg](https://codeberg.org/explore/repos?q=yellow-cms&topic=true&sort=moststars), [GitHub](https://github.com/topics/yellow-cms) and other Git hosting platforms. You can decide whether or not to use experimental extensions on your website. Keep in mind that you have to update experimental extensions manually.

## How to update extensions

The first option is to update extensions in a [web browser](https://github.com/annaesvensson/yellow-edit). Log in with your user account. Go to the settings and check for updates. Your website will show if updates are available. You need to have update rights to update extensions. All user accounts are stored in file `system/extensions/yellow-user.ini`. 

The second option is to update extensions at the [command line](https://github.com/annaesvensson/yellow-install#how-to-use-the-command-line). Open a terminal window. Go to your installation folder, where the file `yellow.php` is. Type `php yellow.php update`. This will show if updates are available. To update all extensions type `php yellow.php update all`. You can optionally add the name of an extension.

The third option is to update extensions manually. Download extensions as ZIP files and copy them into your `system/extensions` folder. Do not unzip ZIP files, leave them unchanged. Open your website in a web browser and click "Reload". This is the only way to update experimental extensions.

## How to uninstall extensions

You can manually remove extensions as PHP files. You can also uninstall extensions at the [command line](https://github.com/annaesvensson/yellow-install#how-to-use-the-command-line). Open a terminal window. Go to your installation folder, where the file `yellow.php` is. Type `php yellow.php uninstall` followed by more arguments.

If files are deleted you can find them in the `system/trash` folder.

## How to show extensions

You can show the current version of your website in a [web browser](https://github.com/annaesvensson/yellow-edit). Log in with your user account. Go to the settings. You can show the installed extensions at the [command line](https://github.com/annaesvensson/yellow-install#how-to-use-the-command-line). Open a terminal window. Go to your installation folder, where the file `yellow.php` is. Type `php yellow.php about`. You can optionally add the name of an extension.

<a id="log-file"></a>The log file shows an overview of what is happening on the website:

```
2026-09-28 14:13:07 info Install Yellow 1.0, PHP 8.4.26, Apache 2.4.68, Linux
2026-09-28 14:13:07 info Install extension 'Core 1.0.1'
2026-09-28 14:13:07 info Install extension 'Edit 1.0.2'
2026-09-28 14:13:07 info Install extension 'Markdown 1.0.2'
2026-09-28 14:13:07 info Install extension 'English 1.0.2'
2026-09-28 14:13:07 info Install extension 'German 1.0.2'
2026-09-28 14:13:07 info Install extension 'Swedish 1.0.2'
```

## Examples

Installing extensions at the command line:

`php yellow.php install`  
`php yellow.php install gallery`  
`php yellow.php install english german swedish`  

Updating extensions at the command line:

`php yellow.php update`  
`php yellow.php update all`  
`php yellow.php update english german swedish`  

Uninstalling extensions at the command line:

`php yellow.php uninstall`  
`php yellow.php uninstall gallery`  
`php yellow.php uninstall english german swedish`  

Showing extensions at the command line:
 
`php yellow.php about`  
`php yellow.php about gallery`  
`php yellow.php about english german swedish`  

## Settings

The following settings can be configured in file `system/extensions/yellow-system.ini`:

`UpdateInstalledRelease` = installed product release  
`UpdateInstalledFile` = file with update settings for installed extensions  
`UpdateMaintainedFile` = file with update settings for maintained extensions  
`UpdateMaintainedUrl` = URL with updates, `auto` for automatic detection  
`UpdateExtensionFile` = file with extension settings  
`UpdateEventPending` = pending events  
`UpdateEventDaily` = time of next daily event  
`UpdateTrashTimeout` = storage of deleted files in seconds  

The following files are important for the functionality of the website:

`system/extensions/yellow-system.ini` = file with system settings  
`system/extensions/yellow-language.ini` = file with language settings  
`system/extensions/yellow-user.ini` = file with user settings  
`system/extensions/yellow-website.log` = log file of the website  

The following files are part of the update mechanism:

`system/extensions/yellow-update-installed.ini` = file with update settings for installed extensions  
`system/extensions/yellow-update-maintained.ini` = file with update settings for maintained extensions  

## Acknowledgements

This extension uses [curl](https://github.com/curl/curl) by Daniel Stenberg. Thank you for the useful library.
