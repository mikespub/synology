<?php

namespace Synology;

/**
 * Class Exception
 *
 * @package Synology
 */
class Exception extends \Exception
{
    /**
     * @param mixed $message
     * @param mixed $code
     */
    public function __construct($message = null, $code = null)
    {
        if (empty($message)) {
            $message = match ($code) {
                101 => 'Invalid parameter',
                102 => 'The requested API does not exist',
                103 => 'The requested method does not exist',
                104 => 'The requested version does not support the functionality',
                105 => 'The logged in session does not have permission',
                106 => 'Session timeout',
                107 => 'Session interrupted by duplicate login',
                400 => 'No such account or incorrect password',
                401 => 'Guest account disabled',
                402 => 'Account disabled',
                403 => 'Wrong password',
                404 => 'Permission denied',
                default => 'Unknown',
            };
        }
        parent::__construct($message, $code);
    }
}
