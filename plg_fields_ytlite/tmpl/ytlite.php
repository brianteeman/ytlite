<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  Fields.ytlite
 *
 * @copyright   (C) 2026 Brian Teeman
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

if (empty($field->value)) {
    return;
}

$url = trim((string) $field->value);

$videoId = '';

$patterns = [
    '~^(?:https?://)?(?:www\.)?youtube\.com/watch\?(?:[^#]*&)?v=([a-zA-Z0-9_-]{11})(?:[&#].*)?$~i',
    '~^(?:https?://)?(?:www\.)?youtube(?:-nocookie)?\.com/(?:embed|v|shorts)/([a-zA-Z0-9_-]{11})(?:[?#].*)?$~i',
    '~^(?:https?://)?youtu\.be/([a-zA-Z0-9_-]{11})(?:[?#].*)?$~i',
];

foreach ($patterns as $pattern) {
    if (preg_match($pattern, $url, $matches)) {
        $videoId = $matches[1];
        break;
    }
}

if ($videoId === '') {
    return;
}

$wa = $this->app->getDocument()->getWebAssetManager();

$wa->registerAndUseStyle('plg_fields_ytlite', 'plg_fields_ytlite/lite-yt-embed.css');
$wa->registerAndUseScript('plg_fields_ytlite', 'plg_fields_ytlite/lite-yt-embed.js', [], ['defer' => true]);

$thumbnail = 'https://i.ytimg.com/vi/' . rawurlencode($videoId) . '/hqdefault.jpg';
?>
<lite-youtube
    videoid="<?php echo htmlspecialchars($videoId, ENT_QUOTES, 'UTF-8'); ?>"
    style="background-image: url('<?php echo htmlspecialchars($thumbnail, ENT_QUOTES, 'UTF-8'); ?>');"
>
    <button type="button" class="lty-playbtn">
        <span class="lyt-visually-hidden"><?php echo Text::_('PLG_FIELDS_YTLITE_PLAY'); ?></span>
    </button>
</lite-youtube>
