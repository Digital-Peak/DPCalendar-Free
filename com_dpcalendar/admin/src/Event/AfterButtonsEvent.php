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
 * Collects the output to display after the buttons of a view.
 *
 * Event name: onDPCalendarAfterButtons
 */
class AfterButtonsEvent extends DPCalendarEvent implements ResultAwareInterface
{
	use ResultAware;
	use ResultTypeStringAware;

	protected array $legacyArgumentsOrder = ['viewName', 'items'];

	protected array $argumentDefaults = ['items' => []];

	protected function onSetViewName(string $value): string
	{
		return $value;
	}

	protected function onSetItems(array $value): array
	{
		return $value;
	}

	/**
	 * The name of the view.
	 */
	public function getViewName(): string
	{
		return $this->arguments['viewName'];
	}

	/**
	 * The items of the view.
	 */
	public function getItems(): array
	{
		return $this->arguments['items'];
	}
}
