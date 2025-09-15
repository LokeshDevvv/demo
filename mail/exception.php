<?php
/**
 * PHPMailer exception handler
 * @package PHPMailer
 */

class PhpMailerException extends \Exception
{
    /**
     * Prettify error message output
     * @return string
     */
     public function errorMessage()
    {
        return '<strong>' . htmlspecialchars($this->getMessage()) . "</strong><br />\n";
    }
}
