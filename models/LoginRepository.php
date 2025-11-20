<?php

class LoginRepository {

    public static function login($username, $password) {
        $db = Connection::connect();
        // Use prepared statements and the 'username' column
        $stmt = $db->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
        if (!$stmt) {
            error_log('DB prepare error: ' . $db->error);
            return null;
        }
        $stmt->bind_param('ss', $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows == 1) {
            $row = $result->fetch_assoc();
            // Map DB username to User model
            $user = new User($row['id'], $row['username'], $row['email'], $row['password'], $row['role']);
            return $user;
        }
        return null;
    }

  public static function createUser($username, $password, $confirmPassword, $email) {
        
        if ($password !== $confirmPassword) {
            return false;
        }

        $db = Connection::connect();
        // Use prepared statement and 'username' column
        $stmt = $db->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        if (!$stmt) {
            error_log('DB prepare error: ' . $db->error);
            return false;
        }
        $hash = md5($password);
        $stmt->bind_param('sss', $username, $email, $hash);
        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }

     public static function getUserById($id) {
        $db = Connection::connect();
        $stmt = $db->prepare("SELECT * FROM users WHERE user_id = ?");
        if (!$stmt) {
            error_log('DB prepare error: ' . $db->error);
            return null;
        }
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return new User($row['user_id'], $row['username'], $row['email'], $row['password'], $row['role']);
        }
        return null;
    }
}