<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2026 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Administrator\Event;

\defined('_JEXEC') or die();

use Joomla\Input\Input;

/**
 * Fired before the component gets dispatched.
 *
 * Event name: onDPCalendarBeforeExecute
 */
class BeforeExecuteEvent extends DPCalendarEvent
{
	protected array $legacyArgumentsOrder = ['input'];

	protected function onSetInput(Input $value): Input
	{
		return $value;
	}

	/**
	 * The input.
	 */
	public function getInput(): Input
	{
		return $this->arguments['input'];
	}
}
