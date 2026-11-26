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
 * Saves an event in an external calendar. Listeners add the id of the saved event as result.
 *
 * Event name: onEventSave
 */
class EventSaveEvent extends DPCalendarEvent implements ResultAwareInterface
{
	use ResultAware;
	use ResultTypeStringAware;

	protected array $legacyArgumentsOrder = ['data'];

	protected function onSetData(array $value): array
	{
		return $value;
	}

	/**
	 * The event data.
	 */
	public function getData(): array
	{
		return $this->arguments['data'];
	}
}
