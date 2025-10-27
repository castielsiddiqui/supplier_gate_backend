<?php
/**
 * Copyright (c) 2016.
 * This file is part of Islam Al-Rayan work, NgageU Company.
 */

/**
 * Created by PhpStorm.
 * User: islam
 * Date: 02/02/16
 * Time: 01:26 م
 */
namespace App\Exceptions;

use Exception;

class LineManagersException extends Exception{
    public function __construct($message, Exception $previous)
    {
        parent::__construct($message, 'HFSystem', $previous);
    }

}