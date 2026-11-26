<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2026 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Administrator\Event;

\defined('_JEXEC') or die();

use Joomla\CMS\Event\Result\ResultAware;
use Joomla\CMS\Event\Result\ResultAwareInterface;
use Joomla\CMS\Event\Result\ResultTypeStringAware;

/**
 * Starts a new payment for a booking. Listeners add the payment output as result.
 *
 * Event name: onDPPaymentNew
 */
class PaymentNewEvent extends DPCalendarEvent implements ResultAwareInterface
{
	use ResultAware;
	use ResultTypeStringAware;

	protected array $legacyArgumentsOrder = ['booking'];

	protected function onSetBooking(\stdClass $value): \stdClass
	{
		return $value;
	}

	/**
	 * The booking.
	 */
	public function getBooking(): \stdClass
	{
		return $this->arguments['booking'];
	}
}
