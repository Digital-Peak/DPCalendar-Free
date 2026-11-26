<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2026 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Administrator\Event;

\defined('_JEXEC') or die();

/**
 * Fired after an event got saved.
 *
 * Event name: onDPCalendarEventAfterSave
 */
class EventAfterSaveEvent extends DPCalendarEvent
{
	protected array $legacyArgumentsOrder = ['event', 'isNew'];

	protected array $argumentDefaults = ['isNew' => false];

	protected function onSetEvent(\stdClass $value): \stdClass
	{
		return $value;
	}

	protected function onSetIsNew(bool $value): bool
	{
		return $value;
	}

	/**
	 * The saved event.
	 */
	public function getEvent(): \stdClass
	{
		return $this->arguments['event'];
	}

	/**
	 * Is the event new.
	 */
	public function getIsNew(): bool
	{
		return $this->arguments['isNew'];
	}
}
