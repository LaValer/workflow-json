<?php

session_start();

class LogoutController
{
    public function index(): void
    {
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
