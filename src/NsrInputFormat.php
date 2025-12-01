<?php

namespace Niths\NsrInputFormat;

class NsrInputFormat
{
    public function hello()
    {
        return 'Hello from NSR Input Format library!';
    }

    public function formatInput($input)
    {
        // Example formatting: trim whitespace and convert to uppercase
        return strtoupper(trim($input));
    }
}
