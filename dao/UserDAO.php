<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/User.php";

class UserDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT id, fullname, username, email, phone, address, avatar, role, status, created_at, updated_at FROM users ORDER BY id DESC");
        $list = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $list[] = $this->mapRow($row);
        }
        return $list;
    }

    public function getById(int $id): ?User
    {
        $stmt = $this->conn->prepare("SELECT id, fullname, username, email, phone, address, avatar, role, status, created_at, updated_at FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->mapRow($row) : null;
    }

    public function insert(User $user, string $plainPassword): bool
    {
        $sql = "INSERT INTO users (fullname, username, email, password_hash, phone, address, role, status)
                VALUES (:fullname, :username, :email, :password_hash, :phone, :address, :role, :status)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            "fullname" => $user->fullname,
            "username" => $user->username,
            "email" => $user->email,
            "password_hash" => password_hash($plainPassword, PASSWORD_DEFAULT),
            "phone" => $user->phone,
            "address" => $user->address,
            "role" => $user->role,
            "status" => $user->status,
        ]);
    }

    public function update(User $user, ?string $newPlainPassword = null): bool
    {
        if ($newPlainPassword !== null && $newPlainPassword !== "") {
            $sql = "UPDATE users
                    SET fullname = :fullname, email = :email, phone = :phone, address = :address,
                        role = :role, status = :status, password_hash = :password_hash
                    WHERE id = :id";
            $params = [
                "id" => $user->id,
                "fullname" => $user->fullname,
                "email" => $user->email,
                "phone" => $user->phone,
                "address" => $user->address,
                "role" => $user->role,
                "status" => $user->status,
                "password_hash" => password_hash($newPlainPassword, PASSWORD_DEFAULT),
            ];
        } else {
            $sql = "UPDATE users
                    SET fullname = :fullname, email = :email, phone = :phone, address = :address,
                        role = :role, status = :status
                    WHERE id = :id";
            $params = [
                "id" => $user->id,
                "fullname" => $user->fullname,
                "email" => $user->email,
                "phone" => $user->phone,
                "address" => $user->address,
                "role" => $user->role,
                "status" => $user->status,
            ];
        }
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute(["id" => $id]);
        return $stmt->rowCount() > 0;
    }

    
    public function findByUsernameOrEmail(string $identifier): ?User
    {
        $sql = "SELECT id, fullname, username, email, password_hash, phone, address, avatar, role, status, created_at, updated_at
                FROM users
                WHERE username = :id1 OR email = :id2
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            "id1" => $identifier,
            "id2" => $identifier,
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        $u = $this->mapRow($row);
        $u->passwordHash = $row["password_hash"];
        return $u;
    }

    private function mapRow(array $row): User
    {
        $u = new User($row["fullname"], $row["username"], $row["email"]);
        $u->id = (int)$row["id"];
        $u->phone = $row["phone"];
        $u->address = $row["address"];
        $u->avatar = $row["avatar"];
        $u->role = $row["role"];
        $u->status = (int)$row["status"];
        $u->createdAt = $row["created_at"];
        $u->updatedAt = $row["updated_at"];
        return $u;
    }
}
