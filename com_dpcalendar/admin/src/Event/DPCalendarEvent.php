<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2026 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Administrator\Event;

\defined('_JEXEC') or die();

use Joomla\CMS\Event\AbstractImmutableEvent;
use Joomla\CMS\Event\ReshapeArgumentsAware;

/**
 * Base class for all DPCalendar events.
 *
 * The arguments are reshaped into the order defined in $legacyArgumentsOrder. Like that
 * the event can be created with named or positional arguments and plugins which do still
 * listen with the legacy method signature, eg. onCalendarsFetch($calendarIds, $type), get
 * the arguments in the expected order.
 */
abstract class DPCalendarEvent extends AbstractImmutableEvent
{
	// @phpstan-ignore traitUse.deprecatedTrait (needed for the positional event arguments)
	use ReshapeArgumentsAware;

	/**
	 * The argument names in the order the legacy listeners expect them.
	 *
	 * @var string[]
	 */
	protected array $legacyArgumentsOrder = [];

	/**
	 * The default values for arguments which are not set.
	 *
	 * @var array<string, mixed>
	 */
	protected array $argumentDefaults = [];

	public function __construct(string $name, array $arguments = [])
	{
		parent::__construct($name, $this->reshapeArguments($arguments, $this->legacyArgumentsOrder, $this->argumentDefaults));
	}
}
