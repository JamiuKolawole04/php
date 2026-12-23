<?php

class AuthService
{
    private $users;

    public function __construct($users)
    {
        $this->users = $users;
    }

    public function register($username, $password)
    {
        $username = trim($username);

        if ($username === '' || $password === '') {
            return 'Username and password are required.';
        }

        if ($this->users->findByUsername($username)) {
            return 'Username is already taken.';
        }

        $this->users->create($username, password_hash($password, PASSWORD_DEFAULT));

        return null;
    }

    public function login($username, $password)
    {
        $user = $this->users->findByUsername(trim($username));

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return null;
    }
}
