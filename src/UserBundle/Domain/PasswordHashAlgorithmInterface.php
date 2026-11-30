<?php

declare(strict_types=1);

namespace SixtyEightPublishers\UserBundle\Domain;

use SensitiveParameter;

interface PasswordHashAlgorithmInterface
{
	/**
	 * @param string $rawPassword
	 *
	 * @return string
	 * @throws \SixtyEightPublishers\UserBundle\Domain\Exception\PasswordException
	 */
	public function hash(#[SensitiveParameter] string $rawPassword): string;
}
