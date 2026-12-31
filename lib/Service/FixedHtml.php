<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Alex
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\MailContentAfterBodyFix\Service;

use OCA\Mail\Service\Html;

/**
 * The parameters are variadic, so that this class stays compatible if Mail adds some
 */
class FixedHtml extends Html {
	private const MAIL_BODY = 1;

	public function sanitizeHtmlMailBody(...$args): string {
		if (is_string($args[self::MAIL_BODY] ?? null)) {
			$args[self::MAIL_BODY] = ContentOutsideBody::moveIntoBody($args[self::MAIL_BODY]);
		}
		return parent::sanitizeHtmlMailBody(...$args);
	}
}
