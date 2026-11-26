<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2026 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Administrator\Event;

\defined('_JEXEC') or die();

/**
 * Syncs the events of the external calendars.
 *
 * Event name: onEventsSync
 */
class EventsSyncEvent extends DPCalendarEvent
{
	protected array $legacyArgumentsOrder = ['plugin', 'calendarIds'];

	protected array $argumentDefaults = ['calendarIds' => []];

	protected function onSetPlugin(?string $value): ?string
	{
		return $value;
	}

	protected function onSetCalendarIds(?array $value): ?array
	{
		return $value;
	}

	/**
	 * The plugin to sync, null for all.
	 */
	public function getPlugin(): ?string
	{
		return $this->arguments['plugin'];
	}

	/**
	 * The calendars to sync, empty for all.
	 */
	public function getCalendarIds(): ?array
	{
		return $this->arguments['calendarIds'];
	}
}
