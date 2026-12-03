# Lite YouTube

## Joomla 6 Custom Field Plugin

A privacy-friendly Joomla custom field plugin for embedding YouTube videos. Instead of loading a full YouTube iframe, along with its scripts and third-party connections, as soon as the page opens, the plugin displays a lightweight video preview. This reduces the work the browser has to do, helping pages containing videos load much faster. A connection to YouTube is made only when a visitor chooses to play the video.

Videos are embedded using YouTube's privacy-enhanced `youtube-nocookie.com` domain.

### Installation

Install the plugin ZIP through Joomla's Extension Installer. Enable **Fields - Lite YouTube** in the Plugins area, then create a custom field of type **Lite YouTube**.

### Usage

Enter a YouTube video URL in the custom field. The plugin extracts the video ID and displays the video when the field is shown on the site.

### Supported URL formats

The plugin recognises the following URL formats:

- `https://www.youtube.com/watch?v=VIDEO_ID`
- `https://youtu.be/VIDEO_ID`
- `https://www.youtube.com/embed/VIDEO_ID`
- `https://www.youtube.com/v/VIDEO_ID`
- `https://www.youtube.com/shorts/VIDEO_ID`
- `https://www.youtube-nocookie.com/embed/VIDEO_ID`

The URLs may use HTTP or HTTPS, and the `www` subdomain is optional where applicable. Additional query parameters are supported. Invalid or unsupported URLs are not rendered.

### Creating a new release

1. Update the version number in both `plg_fields_ytlite/ytlite.xml` and `update.xml`. The two version numbers must match.
2. Update the download URL in `update.xml` to use the matching release tag, for example `v2.1.0`.
3. Commit and push these changes to the `default` branch.
4. Create and push a Git tag using the same version number, prefixed with `v`:

   ```bash
   git checkout default
   git pull
   git tag v2.1.0
   git push origin v2.1.0
   ```

Pushing a tag beginning with `v` starts the **Build and release plugin** GitHub Actions workflow. The workflow packages the contents of `plg_fields_ytlite` into `plg_fields_ytlite.zip`, creates the GitHub release and attaches the ZIP file.

If the workflow fails, open **Actions** in the GitHub repository, select the failed **Build and release plugin** run, and choose **Re-run jobs**.

Before announcing the release, check that the GitHub release contains `plg_fields_ytlite.zip` and that the version and download URL in `update.xml` match the release. You can then check that Joomla discovers the update through the plugin's update server.

### Third-party code

The JavaScript and CSS included with this plugin are from [Paul Irish's Lite YouTube Embed](https://github.com/paulirish/lite-youtube-embed), updated to upstream **v0.4.0** (upstream `main`, commit `2272a112140c7c984452b1a12d10314c4e25ff56`). The files are included in the Joomla plugin and are kept unmodified. The upstream code is licensed under Apache License 2.0; see `LITE-YOUTUBE-EMBED-LICENSE.txt`.
