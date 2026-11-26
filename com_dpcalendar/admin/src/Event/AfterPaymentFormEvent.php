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
use Joomla\Registry\Registry;

/**
 * Collects the output to display after the payment form.
 *
 * Event name: onDPCalendarAfterPaymentForm
 */
class AfterPaymentFormEvent extends DPCalendarEvent implements ResultAwareInterface
{
	use ResultAware;
	use ResultTypeStringAware;

	protected array $legacyArgumentsOrder = ['context', 'item', 'params', 'page'];

	protected array $argumentDefaults = ['page' => 0];

	protected function onSetContext(string $value): string
	{
		return $value;
	}

	protected function onSetItem(object $value): object
	{
		return $value;
	}

	protected function onSetParams(Registry $value): Registry
	{
		return $value;
	}

	protected function onSetPage(?int $value): ?int
	{
		return $value;
	}

	/**
	 * The context.
	 */
	public function getContext(): string
	{
		return $this->arguments['context'];
	}

	/**
	 * The booking.
	 */
	public function getItem(): object
	{
		return $this->arguments['item'];
	}

	/**
	 * The params.
	 */
	public function getParams(): Registry
	{
		return $this->arguments['params'];
	}

	/**
	 * The page.
	 */
	public function getPage(): ?int
	{
		return $this->arguments['page'];
	}
}
