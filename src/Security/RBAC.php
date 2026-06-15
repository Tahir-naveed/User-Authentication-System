<?php

namespace App\Security;

use App\Config\Database;

class RBAC
{
    private $db;
    private $userId;
    private $permissions = [];

    public function __construct($userId)
    {
        $this->db = Database::getInstance()->getConnection();
        $this->userId = $userId;
        $this->loadPermissions();
    }

    /**
     * Load user permissions from database
     */
    private function loadPermissions()
    {
        $stmt = $this->db->prepare(
            "SELECT DISTINCT p.permission_key 
             FROM permissions p
             JOIN role_permissions rp ON p.id = rp.permission_id
             JOIN users u ON u.role = rp.role
             WHERE u.id = ?"
        );
        $stmt->execute([$this->userId]);
        
        $results = $stmt->fetchAll();
        foreach ($results as $row) {
            $this->permissions[] = $row['permission_key'];
        }
    }

    /**
     * Check if user has permission
     */
    public function hasPermission($permissionKey)
    {
        return in_array($permissionKey, $this->permissions);
    }

    /**
     * Check if user has any of the given permissions
     */
    public function hasAnyPermission($permissionKeys)
    {
        if (!is_array($permissionKeys)) {
            $permissionKeys = [$permissionKeys];
        }

        foreach ($permissionKeys as $key) {
            if (in_array($key, $this->permissions)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check if user has all given permissions
     */
    public function hasAllPermissions($permissionKeys)
    {
        if (!is_array($permissionKeys)) {
            $permissionKeys = [$permissionKeys];
        }

        foreach ($permissionKeys as $key) {
            if (!in_array($key, $this->permissions)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Get user role
     */
    public function getUserRole()
    {
        $stmt = $this->db->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->execute([$this->userId]);
        $result = $stmt->fetch();
        return $result ? $result['role'] : null;
    }

    /**
     * Get all user permissions
     */
    public function getPermissions()
    {
        return $this->permissions;
    }

    /**
     * Check if user is admin
     */
    public function isAdmin()
    {
        return $this->getUserRole() === 'admin';
    }

    /**
     * Check if user is moderator
     */
    public function isModerator()
    {
        $role = $this->getUserRole();
        return in_array($role, ['admin', 'moderator']);
    }

    /**
     * Create permission (admin only)
     */
    public function createPermission($permissionKey, $description)
    {
        if (!$this->isAdmin()) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }

        try {
            $stmt = $this->db->prepare(
                "INSERT INTO permissions (permission_key, description) VALUES (?, ?)"
            );
            $stmt->execute([$permissionKey, $description]);
            return ['success' => true, 'message' => 'Permission created'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Assign permission to role (admin only)
     */
    public function assignPermissionToRole($role, $permissionId)
    {
        if (!$this->isAdmin()) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }

        try {
            $stmt = $this->db->prepare(
                "INSERT INTO role_permissions (role, permission_id) VALUES (?, ?)"
            );
            $stmt->execute([$role, $permissionId]);
            return ['success' => true, 'message' => 'Permission assigned'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Get all roles
     */
    public static function getAllRoles()
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT DISTINCT role FROM users");
        return $stmt->fetchAll();
    }

    /**
     * Change user role (admin only)
     */
    public function changeUserRole($targetUserId, $newRole)
    {
        if (!$this->isAdmin()) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }

        try {
            $stmt = $this->db->prepare("UPDATE users SET role = ? WHERE id = ?");
            $stmt->execute([$newRole, $targetUserId]);
            return ['success' => true, 'message' => 'User role updated'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}

?>
