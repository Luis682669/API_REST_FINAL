<?php
namespace App;

interface AuthInterface
{
    public function login($username, $password);
    public function register($username, $password);
}