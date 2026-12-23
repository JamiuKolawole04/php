<?php

require __DIR__ . '/UserRepository.php';
require __DIR__ . '/TaskRepository.php';
require __DIR__ . '/AuthService.php';
require __DIR__ . '/TaskService.php';

class FakeUserRepository
{
    public $users = [];

    public function findByUsername($username)
    {
        foreach ($this->users as $user) {
            if ($user['username'] === $username) {
                return $user;
            }
        }

        return false;
    }

    public function create($username, $password)
    {
        $id = count($this->users) + 1;
        $this->users[] = ['id' => $id, 'username' => $username, 'password' => $password];

        return $id;
    }
}

class FakeTaskRepository
{
    public $tasks = [];

    public function all($userId)
    {
        $result = [];

        foreach ($this->tasks as $task) {
            if ($task['user_id'] == $userId) {
                $result[] = $task;
            }
        }

        return array_reverse($result);
    }

    public function find($id, $userId)
    {
        foreach ($this->tasks as $task) {
            if ($task['id'] == $id && $task['user_id'] == $userId) {
                return $task;
            }
        }

        return false;
    }

    public function create($userId, $title)
    {
        $this->tasks[] = [
            'id' => count($this->tasks) + 1,
            'user_id' => $userId,
            'title' => $title,
            'done' => 0,
        ];
    }

    public function toggle($id, $userId)
    {
        foreach ($this->tasks as $index => $task) {
            if ($task['id'] == $id && $task['user_id'] == $userId) {
                $this->tasks[$index]['done'] = 1 - $task['done'];
            }
        }
    }

    public function update($id, $userId, $title)
    {
        foreach ($this->tasks as $index => $task) {
            if ($task['id'] == $id && $task['user_id'] == $userId) {
                $this->tasks[$index]['title'] = $title;
            }
        }
    }

    public function delete($id, $userId)
    {
        foreach ($this->tasks as $index => $task) {
            if ($task['id'] == $id && $task['user_id'] == $userId) {
                unset($this->tasks[$index]);
            }
        }
    }
}

$passed = 0;
$failed = 0;

function check($name, $condition)
{
    global $passed, $failed;

    if ($condition) {
        $passed++;
        echo "PASS: $name\n";
    } else {
        $failed++;
        echo "FAIL: $name\n";
    }
}

$users = new FakeUserRepository();
$auth = new AuthService($users);

check('register creates a user', $auth->register('alice', 'secret') === null);
check('register hashes the password', $users->users[0]['password'] !== 'secret');
check('duplicate username is rejected', $auth->register('alice', 'other') === 'Username is already taken.');
check('empty username is rejected', $auth->register('', 'secret') === 'Username and password are required.');
check('empty password is rejected', $auth->register('bob', '') === 'Username and password are required.');
check('login succeeds with correct password', $auth->login('alice', 'secret') !== null);
check('login fails with wrong password', $auth->login('alice', 'wrong') === null);
check('login fails for unknown user', $auth->login('nobody', 'secret') === null);

$repo = new FakeTaskRepository();
$tasks = new TaskService($repo);

$tasks->add(1, '  Buy milk  ');
$tasks->add(1, 'Walk dog');
$tasks->add(2, 'Bob task');
$tasks->add(1, '   ');

check('add stores trimmed title', $tasks->find(1, 1)['title'] === 'Buy milk');
check('blank title is ignored on add', count($tasks->all(1)) === 2);
check('list only shows own tasks', count($tasks->all(1)) === 2 && $tasks->all(2)[0]['title'] === 'Bob task');
check('find is scoped to user', $tasks->find(3, 1) === false);

$tasks->toggle(1, 2);
check('other user cannot toggle task', $tasks->find(1, 1)['done'] == 0);
$tasks->toggle(1, 1);
check('toggle marks task done', $tasks->find(1, 1)['done'] == 1);

$tasks->update(1, 1, 'Buy bread');
check('update changes title', $tasks->find(1, 1)['title'] === 'Buy bread');
$tasks->update(1, 2, 'Hacked');
check('other user cannot update task', $tasks->find(1, 1)['title'] === 'Buy bread');
$tasks->update(1, 1, '   ');
check('blank title is ignored on update', $tasks->find(1, 1)['title'] === 'Buy bread');

$tasks->delete(1, 2);
check('other user cannot delete task', $tasks->find(1, 1) !== false);
$tasks->delete(1, 1);
check('delete removes task', $tasks->find(1, 1) === false);

echo "\n$passed passed, $failed failed\n";
exit($failed > 0 ? 1 : 0);
