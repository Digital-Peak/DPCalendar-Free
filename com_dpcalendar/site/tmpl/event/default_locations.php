<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2015 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

\defined('_JEXEC') or die();

use DigitalPeak\Component\DPCalendar\Administrator\HTML\Block\Icon;
use DigitalPeak\Component\DPCalendar\Administrator\Helper\DPCalendarHelper;
use Joomla\CMS\Event\Content\BeforeDisplayEvent;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Uri\Uri;

if (!$this->event->locations || !$this->params->get('event_show_location', '2')) {
	return;
}

$date = $this->dateHelper->getDate($this->event->start_date, $this->event->all_day);
?>
<div class="com-dpcalendar-event__locations com-dpcalendar-event_small">
	<?php if ($this->params->get('event_show_map', '1') == '1'
		&& $this->params->get('event_show_location', '2') == '1' && $this->params->get('map_provider', 'openstreetmap') != 'none') { ?>
		<div class="dp-location">
			<div class="dp-map" data-zoom="<?php echo $this->params->get('event_map_zoom', 4); ?>"
				data-ask-consent="<?php echo $this->params->get('map_ask_consent'); ?>"></div>
			<?php foreach ($this->event->locations as $location) { ?>
				<?php $description = '<a href="' . $this->router->getLocationRoute($location->id) . '">' . $location->title . '</a>'; ?>
				<div class="dp-location__details"
					data-latitude="<?php echo $location->latitude; ?>"
					data-longitude="<?php echo $location->longitude; ?>"
					data-title="<?php echo $this->escape($location->title); ?>"
					data-description="<?php echo $this->escape($description); ?>"
					data-color="<?php echo $location->color; ?>">
				</div>
			<?php } ?>
		</div>
	<?php } ?>
	<?php if ($this->params->get('event_show_location', '2') == '2') { ?>
		<h<?php echo $this->heading + 2; ?> class="dp-heading">
			<?php echo $this->translate('COM_DPCALENDAR_VIEW_EVENT_LOCATION_INFORMATION'); ?>
		</h<?php echo $this->heading + 2; ?>>
		<?php foreach ($this->event->locations as $location) { ?>
			<?php $description = '<a href="' . $this->router->getLocationRoute($location->id) . '">' . $location->title . '</a>'; ?>
			<div class="dp-location">
				<h<?php echo $this->heading + 3; ?> class="dp-heading dp-heading_small">
					<span class=" dp-print-hide">
						<?php echo $this->layoutHelper->renderLayout('block.icon', ['icon' => Icon::LOCATION]); ?>
					</span>
					<?php if ($location->params->get('access-edit')) { ?>
						<a href="<?php echo $this->router->getLocationFormRoute($location->id, Uri::getInstance()); ?>"
							class="dp-link dp-location__edit-link dp-print-hide" aria-label="<?php echo $this->translate('JACTION_EDIT'); ?>">
							<?php echo $this->layoutHelper->renderLayout('block.icon', ['icon' => Icon::EDIT]); ?>
						</a>
					<?php } ?>
					<a href="<?php echo $this->router->getLocationRoute($location->id)
						. '#year=' . $date->format('Y', true) . '&month=' . $date->format('m', true) . '&day=' . $date->format('d', true); ?>"
						class="dp-link dp-location__detail-link dp-print-hide" name="<?php echo 'dp-location-' . $location->id; ?>">
						<?php echo $this->escape($location->title); ?>
					</a>
				</h<?php echo $this->heading + 3; ?>>
				<?php if ($this->params->get('map_provider', 'openstreetmap') != 'none') { ?>
					<div class="dp-button-bar dp-print-hide">
						<button type="button" class="dp-button dp-button-action dp-button-map-site" data-target="new"
							data-href="<?php echo $this->app->bootComponent('dpcalendar')->getMVCFactory()->createModel('Geo', 'Administrator')->getMapLink($location, $this->params->get('event_map_zoom', 4)); ?>">
							<?php echo $this->layoutHelper->renderLayout('block.icon', ['icon' => Icon::MAP]); ?>
							<?php echo $this->translate('COM_DPCALENDAR_VIEW_LOCATION_MAP_SITE_LINK'); ?>
							<?php echo $this->layoutHelper->renderLayout('block.icon', ['icon' => Icon::EXTERNAL]); ?>
						</button>
						<button type="button" class="dp-button dp-button-action dp-button-map-directions" data-target="new"
							data-href="<?php echo $this->app->bootComponent('dpcalendar')->getMVCFactory()->createModel('Geo', 'Administrator')->getDirectionsLink($location, $this->params->get('event_map_zoom', 4)); ?>">
							<?php echo $this->layoutHelper->renderLayout('block.icon', ['icon' => Icon::DIRECTIONS]); ?>
							<?php echo $this->translate('COM_DPCALENDAR_VIEW_LOCATION_MAP_DIRECTIONS_LINK'); ?>
							<?php echo $this->layoutHelper->renderLayout('block.icon', ['icon' => Icon::EXTERNAL]); ?>
						</button>
					</div>
				<?php } ?>
				<?php if ($this->params->get('event_show_map', '1') == '1' && $this->params->get('map_provider', 'openstreetmap') != 'none') { ?>
					<div class="dp-map" data-zoom="<?php echo $this->params->get('event_map_zoom', 4); ?>"
						data-ask-consent="<?php echo $this->params->get('map_ask_consent'); ?>"></div>
				<?php } ?>
				<div class="dp-location__details"
					data-latitude="<?php echo $location->latitude; ?>"
					data-longitude="<?php echo $location->longitude; ?>"
					data-title="<?php echo $this->escape($location->title); ?>"
					data-description="<?php echo $this->escape($description); ?>"
					data-color="<?php echo $location->color; ?>">
					<?php if ($location->street) { ?>
						<dl class="dp-description">
							<dt class="dp-description__label"><?php echo $this->translate('COM_DPCALENDAR_LOCATION_FIELD_STREET_LABEL'); ?></dt>
							<dd class="dp-description__description dp-location__street">
								<?php if ($this->params->get('location_format', 'format_us') == 'format_us') { ?>
									<?php echo $this->escape($location->number . ' ' . $location->street); ?>
								<?php } else { ?>
									<?php echo $this->escape($location->street . ' ' . $location->number); ?>
								<?php } ?>
							</dd>
						</dl>
					<?php } ?>
					<?php if ($location->city) { ?>
						<dl class="dp-description">
							<dt class="dp-description__label"><?php echo $this->translate('COM_DPCALENDAR_LOCATION_FIELD_CITY_LABEL'); ?></dt>
							<dd class="dp-description__description dp-location__city">
								<?php if ($this->params->get('location_format', 'format_us') == 'format_us') { ?>
									<?php echo $this->escape($location->city); ?>
								<?php } else { ?>
									<?php echo $this->escape($location->zip . ' ' . $location->city); ?>
								<?php } ?>
							</dd>
						</dl>
					<?php } ?>
					<?php if ($location->province) { ?>
						<dl class="dp-description">
							<dt class="dp-description__label"><?php echo $this->translate('COM_DPCALENDAR_LOCATION_FIELD_PROVINCE_LABEL'); ?></dt>
							<dd class="dp-description__description dp-location__province">
								<?php if ($this->params->get('location_format', 'format_us') == 'format_us') { ?>
									<?php echo $this->escape($location->province . ' ' . $location->zip); ?>
								<?php } else { ?>
									<?php echo $this->escape($location->province); ?>
								<?php } ?>
							</dd>
						</dl>
					<?php } ?>
					<?php if (!empty($location->country_code_value)) { ?>
						<dl class="dp-description">
							<dt class="dp-description__label"><?php echo $this->translate('COM_DPCALENDAR_LOCATION_FIELD_COUNTRY_LABEL'); ?></dt>
							<dd class="dp-description__description dp-location__country"><?php echo $this->escape(($location->country_code_value)); ?></dd>
						</dl>
					<?php } ?>
					<?php $safeUrl = DPCalendarHelper::getSafeUrl($location->url); ?>
					<?php if ($safeUrl !== '') { ?>
						<?php $u = Uri::getInstance($safeUrl); ?>
						<?php $external = $u->getHost() && Uri::getInstance()->getHost() != $u->getHost(); ?>
						<dl class="dp-description">
							<dt class="dp-description__label"><?php echo $this->translate('COM_DPCALENDAR_FIELD_URL_LABEL'); ?></dt>
							<dd class="dp-description__description dp-location__url">
								<a href="<?php echo $this->escape($safeUrl); ?>" class="dp-link"
									<?php echo $external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
									<?php echo $this->escape($safeUrl); ?>
									<?php if ($external) { ?><span class="dp-sr-only"> <?php echo $this->translate('COM_DPCALENDAR_OPENS_IN_NEW_TAB'); ?></span><?php } ?>
								</a>
							</dd>
						</dl>
					<?php } ?>
				</div>
				<div class="dp-location__description">
					<?php echo trim(implode(
						"\n",
						$this->getDispatcher()->dispatch('onContentBeforeDisplay', new BeforeDisplayEvent('onContentBeforeDisplay', ['context' => 'com_dpcalendar.location', 'subject' => $location, 'params' => $this->params, 'page' => 0]))->getArgument('result', [])
					)); ?>
					<?php echo HTMLHelper::_('content.prepare', $location->description ?: ''); ?>
				</div>
			</div>
		<?php } ?>
	<?php } ?>
</div>
