<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2021 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

\defined('_JEXEC') or die();

use DigitalPeak\Component\DPCalendar\Administrator\Helper\DPCalendarHelper;
use Joomla\CMS\Uri\Uri;

$safeUrl = DPCalendarHelper::getSafeUrl($this->event->url);
if ($safeUrl === '' || !$this->params->get('event_show_url', '1')) {
	return;
}

$u        = Uri::getInstance($safeUrl);
$external = $u->getHost() && Uri::getInstance()->getHost() != $u->getHost();
?>
<dl class="dp-description dp-information__url">
	<dt class="dp-description__label"><?php echo $this->translate('COM_DPCALENDAR_FIELD_CONFIG_EVENT_LABEL_URL'); ?></dt>
	<dd class="dp-description__description">
		<a href="<?php echo $this->escape($safeUrl); ?>" class="dp-link"
			<?php echo $external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
			<?php echo $this->escape(rtrim($u->toString(['host', 'port', 'path', 'query', 'fragment']), '/')); ?>
			<?php if ($external) { ?><span class="dp-sr-only"> <?php echo $this->translate('COM_DPCALENDAR_OPENS_IN_NEW_TAB'); ?></span><?php } ?>
		</a>
	</dd>
</dl>
