<?php

namespace App\Controllers;

class TestController extends BaseController
{
    public function testDb()
    {
        try {
            $db = \Config\Database::connect();
            if ($db->connect()) {
                echo "Database berhasil terkoneksi!";
                
                // Test query
                $query = $db->query("SHOW TABLES");
                echo "<pre>";
                print_r($query->getResult());
                echo "</pre>";
            }
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }
} 