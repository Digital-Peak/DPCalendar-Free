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
use Joomla\CMS\Event\Result\ResultTypeArrayAware;

/**
 * Collects the external calendars from the DPCalendar plugins. Every listener adds an array of calendars as result.
 *
 * Event name: onCalendarsFetch
 */
class CalendarsFetchEvent extends DPCalendarEvent implements ResultAwareInterface
{
	use ResultAware;
	use ResultTypeArrayAware;

	protected array $legacyArgumentsOrder = ['calendarIds', 'type'];

	protected function onSetCalendarIds(mixed $value): mixed
	{
		return $value;
	}

	protected function onSetType(?string $value): ?string
	{
		return $value;
	}

	/**
	 * The calendar id or ids to fetch, null for all.
	 */
	public function getCalendarIds(): mixed
	{
		return $this->arguments['calendarIds'];
	}

	/**
	 * The calendar type, eg. cd for the private calendars.
	 */
	public function getType(): ?string
	{
		return $this->arguments['type'];
	}
}
