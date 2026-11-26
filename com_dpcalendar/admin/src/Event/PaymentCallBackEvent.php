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
 * Fired when a payment provider calls back.
 *
 * Event name: onDPPaymentCallBack
 */
class PaymentCallBackEvent extends DPCalendarEvent implements ResultAwareInterface
{
	use ResultAware;
	use ResultTypeBooleanAware;

	protected array $legacyArgumentsOrder = ['booking', 'data'];

	protected array $argumentDefaults = ['data' => []];

	protected function onSetBooking(\stdClass $value): \stdClass
	{
		return $value;
	}

	protected function onSetData(array $value): array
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

	/**
	 * The callback data.
	 */
	public function getData(): array
	{
		return $this->arguments['data'];
	}
}
