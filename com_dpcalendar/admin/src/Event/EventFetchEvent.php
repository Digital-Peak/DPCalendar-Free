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
use Joomla\CMS\Event\Result\ResultTypeObjectAware;

/**
 * Fetches a single event from the DPCalendar plugins.
 *
 * Event name: onEventFetch
 */
class EventFetchEvent extends DPCalendarEvent implements ResultAwareInterface
{
	use ResultAware;
	use ResultTypeObjectAware;

	protected array $legacyArgumentsOrder = ['eventId'];

	public function __construct(string $name, array $arguments = [])
	{
		$this->resultIsNullable = true;

		parent::__construct($name, $arguments);
	}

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
