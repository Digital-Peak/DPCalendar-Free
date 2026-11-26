<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2026 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

\defined('_JEXEC') or die();

use DigitalPeak\Component\DPCalendar\Administrator\HTML\Block\Icon;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;

$this->dpdocument->loadStyleFile('dpcalendar/views/booking/abort.css');
$this->dpdocument->addStyle($this->params->get('booking_custom_css', ''));

$action = Route::_('index.php?option=com_dpcalendar&task=booking.invite');
$token  = $this->input->get('token', '');
?>
<div class="com-dpcalendar-booking com-dpcalendar-booking-invite<?php echo $this->pageclass_sfx ? ' com-dpcalendar-booking-' . $this->pageclass_sfx : ''; ?>">
	<h3 class="dp-heading">
		<?php echo $this->translate('COM_DPCALENDAR_VIEW_BOOKING_INVITE_HEADING'); ?>
	</h3>
	<p class="com-dpcalendar-booking__text-invite">
		<?php echo $this->translate('COM_DPCALENDAR_VIEW_BOOKING_INVITE_TEXT'); ?>
	</p>
	<div class="com-dpcalendar-booking__actions dp-button-bar">
		<?php foreach ([1 => ['COM_DPCALENDAR_VIEW_BOOKING_INVITE_ACCEPT', Icon::OK], 0 => ['COM_DPCALENDAR_VIEW_BOOKING_INVITE_DECLINE', Icon::CANCEL]] as $accept => [$label, $icon]) { ?>
			<form action="<?php echo $action; ?>" method="post" class="dp-form">
				<input type="hidden" name="uid" value="<?php echo $this->escape($this->booking->uid); ?>">
				<input type="hidden" name="accept" value="<?php echo $accept; ?>">
				<?php if ($token) { ?>
					<input type="hidden" name="token" value="<?php echo $this->escape($token); ?>">
				<?php } ?>
				<?php echo HTMLHelper::_('form.token'); ?>
				<button type="submit" class="dp-button dp-button-invite-<?php echo $accept ? 'accept' : 'decline'; ?>">
					<?php echo $this->layoutHelper->renderLayout('block.icon', ['icon' => $icon]); ?>
					<?php echo $this->translate($label); ?>
				</button>
			</form>
		<?php } ?>
	</div>
</div>
