<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2026 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Administrator\Event;

\defined('_JEXEC') or die();

use Joomla\CMS\Date\Date;
use Joomla\CMS\Event\Result\ResultAware;
use Joomla\CMS\Event\Result\ResultAwareInterface;
use Joomla\CMS\Event\Result\ResultTypeArrayAware;
use Joomla\Registry\Registry;

/**
 * Fetches the events of a calendar from the DPCalendar plugins. Every listener adds an array of events as result.
 *
 * Event name: onEventsFetch
 */
class EventsFetchEvent extends DPCalendarEvent implements ResultAwareInterface
{
	use ResultAware;
	use ResultTypeArrayAware;

	protected array $legacyArgumentsOrder = ['calendarId', 'startDate', 'endDate', 'options'];

	protected function onSetCalendarId(string $value): string
	{
		return $value;
	}

	protected function onSetStartDate(?Date $value): ?Date
	{
		return $value;
	}

	protected function onSetEndDate(?Date $value): ?Date
	{
		return $value;
	}

	protected function onSetOptions(?Registry $value): ?Registry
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

	/**
	 * The start date.
	 */
	public function getStartDate(): ?Date
	{
		return $this->arguments['startDate'];
	}

	/**
	 * The end date.
	 */
	public function getEndDate(): ?Date
	{
		return $this->arguments['endDate'];
	}

	/**
	 * The fetch options.
	 */
	public function getOptions(): ?Registry
	{
		return $this->arguments['options'];
	}
}
