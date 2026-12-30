<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Alex
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\MailContentAfterBodyFix\AppInfo;

use OCA\MailContentAfterBodyFix\Service\FixedHtml;
use OCA\Mail\Service\Html;
use OCP\AppFramework\App;
use OCP\AppFramework\Bootstrap\IBootContext;
use OCP\AppFramework\Bootstrap\IBootstrap;
use OCP\AppFramework\Bootstrap\IRegistrationContext;
use OCP\Server;
use Psr\Log\LoggerInterface;
use Throwable;

class Application extends App implements IBootstrap {
	public const APP_ID = 'mail_content_after_body_fix';

	public function __construct() {
		parent::__construct(self::APP_ID);
	}

	public function register(IRegistrationContext $context): void {
	}

	/**
	 * Mail has no hook for this, so give its container a subclass of the service.
	 * The container of another app is not public API of Nextcloud. If this ever
	 * fails, Mail keeps its own service.
	 */
	public function boot(IBootContext $context): void {
		try {
			if (!Server::get(\OCP\App\IAppManager::class)->isEnabledForUser('mail')) {
				return;
			}
			\OC::$server->getRegisteredAppContainer('mail')->registerService(
				Html::class,
				static fn ($container) => $container->resolve(
					// Extending a final class would be a fatal error
					(new \ReflectionClass(Html::class))->isFinal() ? Html::class : FixedHtml::class,
				),
			);
		} catch (Throwable $e) {
			Server::get(LoggerInterface::class)->warning('Could not extend Mail', [
				'app' => self::APP_ID,
				'exception' => $e,
			]);
		}
	}
}
