<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2026 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Administrator\Event;

\defined('_JEXEC') or die();

use DigitalPeak\Component\DPCalendar\Administrator\Table\ExtcalendarTable;

/**
 * Fired after an external calendar got deleted.
 *
 * Event name: onCalendarAfterDelete
 */
class CalendarAfterDeleteEvent extends DPCalendarEvent
{
	protected array $legacyArgumentsOrder = ['calendar'];

	protected function onSetCalendar(ExtcalendarTable $value): ExtcalendarTable
	{
		return $value;
	}

	/**
	 * The deleted calendar.
	 */
	public function getCalendar(): ExtcalendarTable
	{
		return $this->arguments['calendar'];
	}
}
