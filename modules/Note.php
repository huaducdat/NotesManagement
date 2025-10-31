<?php
class Note
{
    private $pdo;
    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }
    public function getAllByUser($userId, $keyword = '')
    {
        $sql = "SELECT * FROM note WHERE user_id = ?";
        if (!empty($keyword)) {
            $sql .= " AND title LIKE ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$userId, "%$keyword%"]);
        } else {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$userId]);
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function create($userId, $title, $content)
    {
        $stmt = $this->pdo->prepare("INSERT INTO note (user_id, title, content, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())");
        return $stmt->execute([$userId, $title, $content]);
    }
    public function update($id, $title, $content)
    {
        $stmt = $this->pdo->prepare("UPDATE note SET title=?, content=?, updated_at=NOW() WHERE id=?");
        $stmt->execute([$title, $content, $id]);
    }
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM note WHERE id=?");
        return $stmt->execute([$id]);
    }
}
