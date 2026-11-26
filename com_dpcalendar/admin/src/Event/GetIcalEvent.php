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
 * Collects the iCal content of a calendar.
 *
 * Event name: onDPCalendarGetIcal
 */
class GetIcalEvent extends DPCalendarEvent implements ResultAwareInterface
{
	use ResultAware;
	use ResultTypeStringAware;

	protected array $legacyArgumentsOrder = ['calendarId'];

	protected function onSetCalendarId(string $value): string
	{
		return $value;
	}

	/**
	 * The id of the calendar.
	 */
	public function getCalendarId(): string
	{
		return $this->arguments['calendarId'];
	}
}
