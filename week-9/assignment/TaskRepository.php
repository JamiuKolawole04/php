<?php

class TaskRepository
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function all($userId)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM tasks WHERE user_id = ? ORDER BY id DESC');
        $stmt->execute([$userId]);

        return $stmt->fetchAll();
    }

    public function find($id, $userId)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM tasks WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);

        return $stmt->fetch();
    }

    public function create($userId, $title)
    {
        $stmt = $this->pdo->prepare('INSERT INTO tasks (user_id, title) VALUES (?, ?)');
        $stmt->execute([$userId, $title]);
    }

    public function toggle($id, $userId)
    {
        $stmt = $this->pdo->prepare('UPDATE tasks SET done = 1 - done WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
    }

    public function update($id, $userId, $title)
    {
        $stmt = $this->pdo->prepare('UPDATE tasks SET title = ? WHERE id = ? AND user_id = ?');
        $stmt->execute([$title, $id, $userId]);
    }

    public function delete($id, $userId)
    {
        $stmt = $this->pdo->prepare('DELETE FROM tasks WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
    }
}
