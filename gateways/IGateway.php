<?php

namespace gateways;

use config\Connection;

abstract class IGateway {
    protected Connection $connection;

    public function __construct() {
        $this->connection = new Connection();
    }
}
