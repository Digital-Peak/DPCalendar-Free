<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2017 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

\defined('_JEXEC') or die();

use DigitalPeak\Component\DPCalendar\Administrator\Helper\DPCalendarHelper;

$event     = $displayData['event'];
$locations = empty($event->locations) ? [] : (array)$event->locations;
if ($locations === []) {
	$url       = DPCalendarHelper::getSafeUrl($event->url) ?: $displayData['router']->getEventRoute($event->id, $event->catid, true, true);
	$locations = [(object)['url' => $url]];
}
?>
<div class="dpcalendar-schema-event-location">
	<?php foreach ($locations as $location) { ?>
		<div itemprop="location" itemtype="https://schema.org/<?php echo empty($location->title) ? 'VirtualLocation' : 'Place'; ?>" itemscope>
			<?php if (!empty($location->url)) { ?>
				<meta itemprop="url" content="<?php echo htmlspecialchars(DPCalendarHelper::getSafeUrl($location->url), ENT_QUOTES, 'UTF-8'); ?>">
			<?php } ?>
			<?php if (!empty($location->title)) { ?>
				<meta itemprop="name" content="<?php echo htmlspecialchars((string)$location->title, ENT_QUOTES, 'UTF-8'); ?>">
				<div itemprop="address" itemtype="https://schema.org/PostalAddress" itemscope>
					<?php if (!empty($location->city)) { ?>
						<meta itemprop="addressLocality" content="<?php echo htmlspecialchars((string)$location->city, ENT_QUOTES, 'UTF-8'); ?>">
					<?php } ?>
					<?php if (!empty($location->province)) { ?>
						<meta itemprop="addressRegion" content="<?php echo htmlspecialchars((string)$location->province, ENT_QUOTES, 'UTF-8'); ?>">
					<?php } ?>
					<?php if (!empty($location->zip)) { ?>
						<meta itemprop="postalCode" content="<?php echo htmlspecialchars((string)$location->zip, ENT_QUOTES, 'UTF-8'); ?>">
					<?php } ?>
					<?php if (!empty($location->street)) { ?>
						<meta itemprop="streetAddress" content="<?php echo htmlspecialchars($location->street . (empty($location->number) ? '' : ' ' . $location->number), ENT_QUOTES, 'UTF-8'); ?>">
					<?php } ?>
					<?php if (!empty($location->country_code_value)) { ?>
						<meta itemprop="addressCountry" content="<?php echo htmlspecialchars((string)($location->country_code_value), ENT_QUOTES, 'UTF-8'); ?>">
					<?php } ?>
				</div>
			<?php } ?>
		</div>
	<?php } ?>
</div>
