# Lite YouTube

## Joomla Custom Field Plugin

A Joomla custom field plugin that displays YouTube videos using the [Lite YouTube Embed](https://github.com/paulirish/lite-youtube-embed) facade. The placeholder looks like an embedded video, but the YouTube player is loaded only when a visitor chooses to play it.

Videos are embedded using the privacy-enhanced `youtube-nocookie.com` domain.

### Installation

Install the plugin ZIP through Joomla's Extension Installer. Enable **Fields - Lite YouTube** in the Plugins area, then create a custom field of type **Lite YouTube**.

### Usage

Paste a YouTube video URL into the field. The plugin recognises standard watch, short, embed, Shorts and privacy-enhanced YouTube URLs. The video ID is extracted automatically.

### Supported URL formats

- `https://www.youtube.com/watch?v=YE7VzlLtp-4`
- `https://youtu.be/YE7VzlLtp-4`
- `https://www.youtube.com/embed/YE7VzlLtp-4`
- `https://www.youtube.com/shorts/YE7VzlLtp-4`
- `https://www.youtube-nocookie.com/embed/YE7VzlLtp-4`

Invalid or unsupported URLs are not rendered.

### Compatibility

Joomla 4.4 and later, including Joomla 5 and Joomla 6.

### Third-party code

The JavaScript and CSS in `media/js` and `media/css` are taken directly from the upstream [Paul Irish Lite YouTube Embed](https://github.com/paulirish/lite-youtube-embed), currently **v0.4.0** (upstream `main`, commit `2272a112140c7c984452b1a12d10314c4e25ff56`). They are kept unmodified so that upstream fixes can be incorporated cleanly. The upstream code is licensed under Apache License 2.0; see `LITE-YOUTUBE-EMBED-LICENSE.txt`.
