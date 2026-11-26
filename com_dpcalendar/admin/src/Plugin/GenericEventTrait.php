<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2026 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Administrator\Plugin;

\defined('_JEXEC') or die();

use Joomla\CMS\Event\Result\ResultAwareInterface;
use Joomla\Event\Event;

/**
 * Helper functions for events which are triggered by third party extensions with
 * positional arguments, eg. $app->triggerEvent('onRsformAfterConfirmPayment', [$id]).
 * Joomla wraps them into a generic event where the arguments are numerically indexed.
 */
trait GenericEventTrait
{
	/**
	 * Returns the positional arguments of the given event without the result.
	 */
	protected function getEventArguments(Event $event): array
	{
		$arguments = $event->getArguments();
		unset($arguments['result']);

		return array_values($arguments);
	}

	/**
	 * Adds the given value to the result of the event.
	 */
	protected function addEventResult(Event $event, mixed $value): void
	{
		if ($event instanceof ResultAwareInterface) {
			$event->addResult($value);

			return;
		}

		$result   = $event->getArgument('result', []) ?: [];
		$result[] = $value;

		$event->setArgument('result', $result);
	}
}
