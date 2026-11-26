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
 * Collects the payment providers. Every listener adds an array of providers as result.
 *
 * Event name: onDPPaymentProviders
 */
class PaymentProvidersEvent extends DPCalendarEvent implements ResultAwareInterface
{
	use ResultAware;
	use ResultTypeArrayAware;
}
