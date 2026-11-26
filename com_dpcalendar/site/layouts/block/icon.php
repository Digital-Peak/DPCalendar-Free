<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2018 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

\defined('_JEXEC') or die();

use DigitalPeak\Component\DPCalendar\Administrator\HTML\Block\Icon;
use Joomla\CMS\Application\CMSApplication;
use Joomla\CMS\Factory;

$app  = Factory::getApplication();
if (!$app instanceof CMSApplication) {
	return '';
}

$icon = basename((string)$displayData['icon']);
$path = JPATH_ROOT . '/templates/' . $app->getTemplate() . '/images/com_dpcalendar/icons/' . $icon . '.svg';
if (!file_exists($path)) {
	$path = JPATH_ROOT . '/templates/' . $app->getTemplate() . '/images/icons/' . $icon . '.svg';
}

if (!file_exists($path)) {
	$path = JPATH_ROOT . '/media/com_dpcalendar/images/icons/' . $icon . '.svg';
}

if (!file_exists($path)) {
	echo '';
	return;
}

if (!empty($displayData['raw'])) {
	echo @file_get_contents($path);
	return;
}

// Icons without a title are decorative and hidden from assistive technologies
$title = empty($displayData['title']) ? '' : htmlspecialchars((string)$displayData['title'], ENT_QUOTES, 'UTF-8');

if (array_key_exists($path, Icon::$pathCache) && (!array_key_exists('force', $displayData) || !$displayData['force'])) {
	$content = '<svg' . ($title !== '' ? ' role="img"><title>' . $title . '</title>' : ' aria-hidden="true" focusable="false">')
		. '<use href="#dp-icon-' . $icon . '"/></svg>';
} else {
	Icon::$pathCache[$path] = $path;

	$content = @file_get_contents($path) ?: '';
	if ($title !== '') {
		$content = str_replace('><path', '><title>' . $title . '</title><path', $content);
	}

	$content = str_replace('<svg', '<svg id="dp-icon-' . $icon . '"' . ($title !== '' ? ' role="img"' : ' aria-hidden="true" focusable="false"'), $content);
}
?>
<span class="dp-icon dp-icon_<?php echo $icon; ?>"<?php echo $title === '' ? ' aria-hidden="true"' : ''; ?>><?php echo $content; ?></span>
