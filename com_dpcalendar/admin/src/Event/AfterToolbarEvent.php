<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2026 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Administrator\Event;

\defined('_JEXEC') or die();

use Joomla\CMS\Toolbar\Toolbar;

/**
 * Fired after the toolbar of a view got created.
 *
 * Event name: onDPCalendarAfterToolbar
 */
class AfterToolbarEvent extends DPCalendarEvent
{
	protected array $legacyArgumentsOrder = ['viewName', 'toolbar'];

	protected function onSetViewName(string $value): string
	{
		return $value;
	}

	protected function onSetToolbar(Toolbar $value): Toolbar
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
	 * The toolbar.
	 */
	public function getToolbar(): Toolbar
	{
		return $this->arguments['toolbar'];
	}
}
