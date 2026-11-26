<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2018 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

\defined('_JEXEC') or die();

use DigitalPeak\Component\DPCalendar\Administrator\HTML\Block\Icon;
use DigitalPeak\Component\DPCalendar\Administrator\Helper\DPCalendarHelper;
use Joomla\CMS\Event\Content\BeforeDisplayEvent;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Uri\Uri;

?>
<div class="com-dpcalendar-locations__details com-dpcalendar-locations-full__details">
	<?php foreach ($this->locationGroups as $id => $locations) { ?>
		<div class="dp-location-group dp-location-group-<?php echo $id; ?>">
			<?php if ($id) { ?>
				<h2 class="dp-location-group__label">
					<?php echo $this->params->get('locations_output_grouping', 0) != 'country' ? $id : $locations[0]->country_code_value; ?>
				</h2>
			<?php } ?>
			<div class="dp-location-group__locations">
				<?php foreach ($locations as $location) { ?>
					<?php $description = '<a href="' . $this->router->getLocationRoute($location->id) . '">' . $location->title . '</a>'; ?>
					<div class="dp-location" id="<?php echo 'dp-location-' . $location->id; ?>">
						<h<?php echo $id ? 3 : 2; ?> class="dp-heading">
							<span class="dp-heading__icon" style="color: #<?php echo $location->color; ?>">
								<?php echo $this->layoutHelper->renderLayout('block.icon', ['icon' => Icon::LOCATION]); ?>
							</span>
							<a href="<?php echo $this->router->getLocationRoute($location->id); ?>" class="dp-link">
								<?php echo $this->escape($location->title); ?>
							</a>
						</h<?php echo $id ? 3 : 2; ?>>
						<div class="dp-location__buttons dp-button-bar">
							<?php if ($location->params->get('access-edit')) { ?>
								<button type="button" class="dp-button dp-button-action dp-button-edit"
									data-href="<?php echo $this->router->getLocationFormRoute($location->id); ?>">
									<?php echo $this->layoutHelper->renderLayout('block.icon', ['icon' => Icon::EDIT]); ?>
									<?php echo $this->translate('JACTION_EDIT'); ?>
								</button>
							<?php } ?>
							<?php if ($this->params->get('map_provider', 'openstreetmap') != 'none') { ?>
								<button type="button" class="dp-button dp-button-action dp-button-map-site" data-target="new"
									data-href="<?php echo $this->app->bootComponent('dpcalendar')->getMVCFactory()->createModel('Geo', 'Administrator')->getMapLink($location, $this->params->get('locations_map_zoom', 10)); ?>">
									<?php echo $this->layoutHelper->renderLayout('block.icon', ['icon' => Icon::MAP]); ?>
									<?php echo $this->translate('COM_DPCALENDAR_VIEW_LOCATION_MAP_SITE_LINK'); ?>
									<?php echo $this->layoutHelper->renderLayout('block.icon', ['icon' => Icon::EXTERNAL]); ?>
								</button>
								<button type="button" class="dp-button dp-button-action dp-button-map-directions" data-target="new"
									data-href="<?php echo $this->app->bootComponent('dpcalendar')->getMVCFactory()->createModel('Geo', 'Administrator')->getDirectionsLink($location, $this->params->get('locations_map_zoom', 10)); ?>">
									<?php echo $this->layoutHelper->renderLayout('block.icon', ['icon' => Icon::DIRECTIONS]); ?>
									<?php echo $this->translate('COM_DPCALENDAR_VIEW_LOCATION_MAP_DIRECTIONS_LINK'); ?>
									<?php echo $this->layoutHelper->renderLayout('block.icon', ['icon' => Icon::EXTERNAL]); ?>
								</button>
							<?php } ?>
						</div>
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
							<?php if ($location->rooms) { ?>
								<dl class="dp-description">
									<dt class="dp-description__label"><?php echo $this->translate('COM_DPCALENDAR_ROOMS'); ?></dt>
									<dd class="dp-description__description dp-location__rooms">
										<?php foreach ($location->rooms as $room) { ?>
											<div class="dp-location__room"><?php echo $this->escape($room->title); ?></div>
										<?php } ?>
									</dd>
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
			</div>
		</div>
	<?php } ?>
</div>
