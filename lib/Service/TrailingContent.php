<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Alex
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\MailContentAfterBodyFix\Service;

class TrailingContent {
	/**
	 * Move content after the first </body></html> back into the body
	 */
	public static function moveIntoBody(string $html): string {
		// Conditionals like <![endif]> can stand between the closing tags. Mail removes them as well.
		$clean = preg_replace('/<!\[\s*(?:end)?if\b[^\]]*\]\s*>/i', '', $html) ?? $html;
		if (preg_match('~</body\s*>\s*</html\s*>(?=\s*\S)~i', $clean, $match, PREG_OFFSET_CAPTURE) !== 1) {
			return $html;
		}
		[$end, $position] = $match[0];
		$tail = substr($clean, $position + strlen($end));
		$tail = preg_replace('~<!DOCTYPE[^>]*>|</?(?:html|body)\b[^>]*>~i', '', $tail) ?? $tail;
		return substr($clean, 0, $position) . $tail . '</body></html>';
	}
}
