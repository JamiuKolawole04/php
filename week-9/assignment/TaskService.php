<?php

class TaskService
{
    private $tasks;

    public function __construct($tasks)
    {
        $this->tasks = $tasks;
    }

    public function all($userId)
    {
        return $this->tasks->all($userId);
    }

    public function find($id, $userId)
    {
        return $this->tasks->find($id, $userId);
    }

    public function add($userId, $title)
    {
        $title = trim($title);

        if ($title !== '') {
            $this->tasks->create($userId, $title);
        }
    }

    public function toggle($id, $userId)
    {
        $this->tasks->toggle($id, $userId);
    }

    public function update($id, $userId, $title)
    {
        $title = trim($title);

        if ($title !== '') {
            $this->tasks->update($id, $userId, $title);
        }
    }

    public function delete($id, $userId)
    {
        $this->tasks->delete($id, $userId);
    }
}
