<?php

namespace Eatonline\Interfaces;

/**
 * Интерфейс паттерна «Одиночка»
 *
 * Interface SingletonInterface
 *
 * @package Cosget\Interfaces
 */
interface SingletonInterface
{
	/**
	 * @return self
	 */
	public static function getInstance();
}
