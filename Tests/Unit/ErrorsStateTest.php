<?php

namespace Tests\Unit;

/**
 * imap_errors() and imap_last_error() behave like ext-imap: imap_errors() returns false when there are no errors,
 * and clears both the error list and the last error, so imap_last_error() returns false afterwards.
 */
class ErrorsStateTest extends \PHPUnit\Framework\TestCase
	{
	protected function setUp() : void
		{
		\imap_errors();
		}

	public function testNoErrors() : void
		{
		$this->assertFalse(\imap_errors());
		$this->assertFalse(\imap_last_error());
		}

	public function testErrorsClearsLastError() : void
		{
		\PHPFUI\Imap2\Errors::appendError('first error');
		\PHPFUI\Imap2\Errors::appendError('second error');

		$this->assertSame('second error', \imap_last_error());
		$this->assertSame(['first error', 'second error'], \imap_errors());
		$this->assertFalse(\imap_last_error());
		$this->assertFalse(\imap_errors());
		}

	public function testLastErrorKeptUntilErrorsIsCalled() : void
		{
		\PHPFUI\Imap2\Errors::appendError('an error');

		$this->assertSame('an error', \imap_last_error());
		$this->assertSame('an error', \imap_last_error());
		\imap_errors();
		$this->assertFalse(\imap_last_error());
		}
	}
