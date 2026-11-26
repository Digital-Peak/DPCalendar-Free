<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2026 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Administrator\Event;

\defined('_JEXEC') or die();

/**
 * Fired after a booking got saved.
 *
 * Event name: onDPCalendarAfterBookingFinished
 */
class AfterBookingFinishedEvent extends DPCalendarEvent
{
	protected array $legacyArgumentsOrder = ['booking', 'tickets'];

	protected array $argumentDefaults = ['tickets' => []];

	protected function onSetBooking(object $value): object
	{
		return $value;
	}

	protected function onSetTickets(array $value): array
	{
		return $value;
	}

	/**
	 * The booking.
	 */
	public function getBooking(): object
	{
		return $this->arguments['booking'];
	}

	/**
	 * The tickets of the booking.
	 */
	public function getTickets(): array
	{
		return $this->arguments['tickets'];
	}
}
