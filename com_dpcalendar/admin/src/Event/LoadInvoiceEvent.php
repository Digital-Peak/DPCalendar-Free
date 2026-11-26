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
use Joomla\CMS\Event\Result\ResultTypeArrayAware;

/**
 * Loads the invoice of a booking from the payment plugins.
 *
 * Event name: onDPCalendarLoadInvoice
 */
class LoadInvoiceEvent extends DPCalendarEvent implements ResultAwareInterface
{
	use ResultAware;
	use ResultTypeArrayAware;

	protected array $legacyArgumentsOrder = ['booking'];

	public function __construct(string $name, array $arguments = [])
	{
		$this->resultIsNullable = true;

		parent::__construct($name, $arguments);
	}

	protected function onSetBooking(\stdClass $value): \stdClass
	{
		return $value;
	}

	/**
	 * The booking.
	 */
	public function getBooking(): \stdClass
	{
		return $this->arguments['booking'];
	}
}
