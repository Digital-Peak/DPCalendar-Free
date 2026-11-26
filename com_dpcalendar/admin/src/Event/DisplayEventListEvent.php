<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2026 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Administrator\Event;

\defined('_JEXEC') or die();

/**
 * Fired before a list of events gets displayed.
 *
 * Event name: onContentDisplayEventList
 */
class DisplayEventListEvent extends DPCalendarEvent
{
	protected array $legacyArgumentsOrder = ['context', 'calendarIds', 'events'];

	protected array $argumentDefaults = ['calendarIds' => [], 'events' => []];

	protected function onSetContext(string $value): string
	{
		return $value;
	}

	protected function onSetCalendarIds(array $value): array
	{
		return $value;
	}

	protected function onSetEvents(array $value): array
	{
		return $value;
	}

	/**
	 * The context.
	 */
	public function getContext(): string
	{
		return $this->arguments['context'];
	}

	/**
	 * The calendar ids.
	 */
	public function getCalendarIds(): array
	{
		return $this->arguments['calendarIds'];
	}

	/**
	 * The events.
	 */
	public function getEvents(): array
	{
		return $this->arguments['events'];
	}
}
