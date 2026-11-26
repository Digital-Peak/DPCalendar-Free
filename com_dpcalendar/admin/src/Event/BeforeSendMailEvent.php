<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2026 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Administrator\Event;

\defined('_JEXEC') or die();

use Joomla\CMS\Mail\MailerInterface;

/**
 * Fired before a mail gets sent.
 *
 * Event name: onDPCalendarBeforeSendMail
 */
class BeforeSendMailEvent extends DPCalendarEvent
{
	protected array $legacyArgumentsOrder = ['context', 'mailer', 'data'];

	protected function onSetContext(string $value): string
	{
		return $value;
	}

	protected function onSetMailer(MailerInterface $value): MailerInterface
	{
		return $value;
	}

	protected function onSetData(mixed $value): mixed
	{
		return $value;
	}

	/**
	 * The context, eg. com_dpcalendar.booking.new.
	 */
	public function getContext(): string
	{
		return $this->arguments['context'];
	}

	/**
	 * The mailer.
	 */
	public function getMailer(): MailerInterface
	{
		return $this->arguments['mailer'];
	}

	/**
	 * The data of the mail.
	 */
	public function getData(): mixed
	{
		return $this->arguments['data'];
	}
}
