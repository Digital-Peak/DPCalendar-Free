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
use Joomla\CMS\Event\Result\ResultTypeMixedAware;

/**
 * Executes an action on a plugin.
 *
 * Event name: onDPCalendarDoAction
 */
class DoActionEvent extends DPCalendarEvent implements ResultAwareInterface
{
	use ResultAware;
	use ResultTypeMixedAware;

	protected array $legacyArgumentsOrder = ['action', 'plugin', 'data'];

	protected array $argumentDefaults = ['data' => null];

	protected function onSetAction(string $value): string
	{
		return $value;
	}

	protected function onSetPlugin(string $value): string
	{
		return $value;
	}

	protected function onSetData(mixed $value): mixed
	{
		return $value;
	}

	/**
	 * The action.
	 */
	public function getAction(): string
	{
		return $this->arguments['action'];
	}

	/**
	 * The name of the plugin.
	 */
	public function getPlugin(): string
	{
		return $this->arguments['plugin'];
	}

	/**
	 * The data passed to the action.
	 */
	public function getData(): mixed
	{
		return $this->arguments['data'];
	}
}
