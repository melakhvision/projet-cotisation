<?php

namespace App\Models;

use App\Core\SessionManager;

class BaseModel {
    protected function getDb($key) {
        return SessionManager::get($key);
    }

    protected function setDb($key, $value) {
        SessionManager::set($key, $value);
    }
}
