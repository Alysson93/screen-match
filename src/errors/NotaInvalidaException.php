<?php

namespace ScreenMatch\errors;

class NotaInvalidaException extends \InvalidArgumentException {

    public function __construct() {
        parent::__construct('Nota precisa estar entre 0 e 10');
    }

}