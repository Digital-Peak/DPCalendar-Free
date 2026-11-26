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
use Joomla\CMS\Event\Result\ResultTypeBooleanAware;

/**
 * Deletes an event in an external calendar.
 *
 * Event name: onEventDelete
 */
class EventDeleteEvent extends DPCalendarEvent implements ResultAwareInterface
{
	use ResultAware;
	use ResultTypeBooleanAware;

	protected array $legacyArgumentsOrder = ['eventId'];

	protected function onSetEventId(string $value): string
	{
		return $value;
	}

	/**
	 * The id of the event.
	 */
	public function getEventId(): string
	{
		return $this->arguments['eventId'];
	}
}
